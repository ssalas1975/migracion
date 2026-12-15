<?php

namespace Imagely\NGG\DataMapper;

use Imagely\NGG\Display\I18N;
use Imagely\NGG\Util\Transient;

/**
 * Abstract base driver class for data mappers.
 *
 * Provides common functionality for database operations and entity management.
 */
abstract class DriverBase {

	/**
	 * Object name for this driver.
	 *
	 * @var string
	 */
	public $_object_name;

	/**
	 * Column definitions.
	 *
	 * @var array
	 */
	public $_columns = [];

	/**
	 * Table columns cache.
	 *
	 * @var array
	 */
	public $_table_columns = [];

	/**
	 * Serialized columns list.
	 *
	 * @var array
	 */
	public $_serialized_columns = [];

	/**
	 * Primary key column name.
	 *
	 * @var string
	 */
	public $primary_key_column = '';

	/**
	 * Whether to use cache.
	 *
	 * @var bool
	 */
	public $use_cache;

	/**
	 * Cache array.
	 *
	 * @var array
	 */
	public $cache = [];

	/**
	 * WP object cache group. Set in subclasses to enable cross-request caching.
	 *
	 * @var string
	 */
	protected $object_cache_group = '';

	/**
	 * Memoized cache version for this request; reset by flush_query_cache().
	 *
	 * @var string|null
	 */
	private ?string $cache_version_memo = null; // phpcs:ignore PHPCompatibility.Classes.NewTypedProperties.Found -- Plugin requires PHP 7.4 (nggallery.php header), which supports typed properties.

	/**
	 * TTL in seconds for WP object cache entries; filterable with ngg_object_cache_ttl.
	 *
	 * Kept short: entries a concurrent request leaves under a retired version are only
	 * reclaimed by expiry.
	 *
	 * @var int
	 */
	protected $object_cache_ttl = HOUR_IN_SECONDS;

	/**
	 * Default cap on the entries one cache version of a group may hold.
	 */
	const OBJECT_CACHE_MAX_ENTRIES = 1000;

	/**
	 * Default cap on the serialized bytes one cache version of a group may hold.
	 */
	const OBJECT_CACHE_MAX_BYTES = 16 * MB_IN_BYTES;

	/**
	 * This request's persistent-cache bookkeeping, keyed by "<blog id>:<group>".
	 *
	 * - written:       the group's query cache was flushed (a write) during this request.
	 * - pending:       [ version => [ md5 => bytes ] ] entries this request stores at shutdown.
	 * - queue:         [ version => [ md5 => rows ] ] the rows of those entries.
	 * - needs_version: the group has no version key (none was found, or a write deleted it);
	 *   one is created at shutdown.
	 * - held:          [ version => [ entries, bytes ] ] what the version held when this request
	 *   first queued an entry for it.
	 * - ttl:           TTL of the entries and their bookkeeping.
	 * - ver_ttl:       TTL of a version key this request creates.
	 *
	 * Nothing is written to the object cache before shutdown except a write's own invalidation.
	 * With a full `noeviction` Redis, Redis Object Cache stops sending commands after the first
	 * refused one, so a store refused earlier in the request would keep the rotation from
	 * reaching Redis and leave the pre-write rows readable.
	 *
	 * A version's index is one slot per request that stored into it ("<group>_idx<n>_v<version>",
	 * n from an atomic counter) plus entry and byte totals, so concurrent requests never overwrite
	 * each other's bookkeeping.
	 *
	 * @var array
	 */
	private static $object_cache_state = [];

	/**
	 * Set once the object cache backend has thrown; the persistent layer is skipped from then on.
	 *
	 * @var bool
	 */
	private static $object_cache_failed = false;

	/**
	 * Whether record_object_cache_index() is hooked to shutdown.
	 *
	 * @var bool
	 */
	private static $object_cache_shutdown_hooked = false;

	/**
	 * Model class name.
	 *
	 * @var string
	 */
	public $model_class = '';

	/**
	 * Constructor.
	 *
	 * @param string $object_name The object name.
	 */
	public function __construct( $object_name = '' ) {
		$this->_object_name = $object_name;
		$this->lookup_columns();
	}

	abstract public function add_where_clause( $where_clauses, $join );
	abstract public function save_entity( $entity );
	abstract public function select( $fields = null );

	/**
	 * Appends a raw SQL fragment directly to the WHERE clause list, bypassing
	 * _parse_where_clause(). Use for conditions the parameterized system cannot
	 * express, such as OR predicates or IS NULL checks.
	 *
	 * Only supported by TableDriver. Drivers that do not use direct SQL (e.g.
	 * WPPostDriver) will throw a BadMethodCallException at runtime.
	 *
	 * The caller is responsible for ensuring the SQL is safe (no user input).
	 *
	 * @param string $sql Raw SQL condition, e.g. 'exclude = 0 OR exclude IS NULL'.
	 *
	 * @phpcs:ignore Squiz.Commenting.FunctionComment.InvalidNoReturn -- This base stub always throws; @return documents the contract TableDriver implements.
	 * @return self
	 * @throws \BadMethodCallException When called on a driver that does not support raw SQL.
	 */
	public function where_raw( $sql ) {
		throw new \BadMethodCallException(
			static::class . ' does not support where_raw(). Use TableDriver-based mappers for raw SQL conditions.'
		);
	}

	/**
	 * Gets the object name.
	 *
	 * @return string The object name.
	 */
	public function get_object_name() {
		return $this->_object_name;
	}

	/**
	 * Gets the table name.
	 *
	 * @global string $table_prefix
	 * @return string The table name.
	 */
	public function get_table_name() {
		global $table_prefix;
		global $wpdb;

		$prefix = $table_prefix;

		if ( null !== $wpdb && null !== $wpdb->prefix ) {
			$prefix = $wpdb->prefix;
		}

		return \apply_filters( 'ngg_datamapper_table_name', $prefix . $this->_object_name, $this->_object_name );
	}

	/**
	 * Looks up using SQL the columns existing in the database.
	 *
	 * Result is cached.
	 *
	 * @return array Array of column names.
	 */
	public function lookup_columns() {
		// Avoid doing multiple SHOW COLUMNS if we can help it.
		$key                  = Transient::create_key( 'col_in_' . $this->get_table_name(), 'columns' );
		$this->_table_columns = Transient::fetch( $key, false );

		if ( ! $this->_table_columns ) {
			$this->update_columns_cache();
		}

		return $this->_table_columns;
	}

	/**
	 * Looks up using SQL the columns existing in the database.
	 *
	 * @return void
	 */
	public function update_columns_cache() {
		global $wpdb;

		$key = Transient::create_key( 'col_in_' . $this->get_table_name(), 'columns' );

		$this->_table_columns = [];

		// $wpdb->prepare() cannot be used just yet as it only supported the %i placeholder for column names as of
		// WordPress 6.2 which is newer than NextGEN's current minimum WordPress version.
		//
		// TODO: Once NextGEN's minimum WP version is 6.2 or higher use wpdb->prepare() here.
		//
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.DirectQuery
		foreach ( $wpdb->get_results( "SHOW COLUMNS FROM {$this->get_table_name()}" ) as $row ) {
			$this->_table_columns[] = $row->Field;
		}

		Transient::update( $key, $this->_table_columns );
	}

	/**
	 * Checks if a column exists in the table.
	 *
	 * @param string $column_name The column name to check.
	 * @return bool True if the column exists, false otherwise.
	 */
	public function has_column( $column_name ) {
		if ( empty( $this->_table_columns ) ) {
			$this->lookup_columns();
		}
	  // phpcs:ignore WordPress.PHP.StrictInArray.MissingTrueStrict
		return array_search( $column_name, $this->_table_columns ) !== false;
	}

	/**
	 * Gets the primary key column name.
	 *
	 * @return string
	 */
	public function get_primary_key_column() {
		return $this->primary_key_column;
	}

	/**
	 * Returns the current version token for this mapper's WP object cache group.
	 *
	 * When the group has none, this request reads it from the database and creates one at
	 * shutdown, after any write it makes. Results are only stored under a version that existed
	 * before they were read: a write deletes the key once its rows are committed, so entries a
	 * request read before that commit can never land under a version created after it.
	 *
	 * @return string|null Null when there is none to use this request, or the backend failed.
	 */
	private function get_cache_version() {
		if ( $this->cache_version_memo !== null ) {
			return '' === $this->cache_version_memo ? null : $this->cache_version_memo;
		}
		$group = $this->object_cache_group;
		$ver   = self::backend_get( $group . '_ver', $group, true );
		if ( self::$object_cache_failed ) {
			return null;
		}
		if ( ! is_string( $ver ) || '' === $ver ) {
			$this->request_cache_version();
			$this->cache_version_memo = '';
			return null;
		}
		$this->cache_version_memo = $ver;
		return $ver;
	}

	/**
	 * Has this request create the group's version key at shutdown.
	 *
	 * @return void
	 */
	private function request_cache_version() {
		$state                  = &self::object_cache_state( $this->object_cache_group );
		$state['needs_version'] = true;
		// Writes delete the key, so its lifetime does not decide what is fresh; it only decides
		// how often a request finds none and has to leave its rows uncached.
		$state['ver_ttl'] = max( DAY_IN_SECONDS, $this->get_object_cache_ttl() );
		self::hook_object_cache_shutdown();
	}

	/**
	 * Stores a query result for this request and, when allowed, queues it for the persistent
	 * object cache, which it reaches at shutdown.
	 *
	 * @param string $key     Cache key (the SQL or query args).
	 * @param array  $results Query result rows.
	 * @return void
	 */
	public function cache( $key, $results ) {
		if ( ! $this->use_cache ) {
			return;
		}
		$this->cache[ $key ] = $results;

		// run_query() treats an empty result as a miss, so storing one persistently is a wasted write.
		if ( empty( $results ) || ! $this->query_cache_is_shared() ) {
			return;
		}
		$version = $this->get_cache_version();
		if ( null === $version ) {
			return;
		}

		$group = $this->object_cache_group;
		$hash  = md5( $key );
		$state = &self::object_cache_state( $group );
		if ( isset( $state['pending'][ $version ][ $hash ] ) ) {
			return;
		}

		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize -- Size estimate only; the backend serializes the value itself.
		$bytes = strlen( serialize( $results ) );
		if ( ! $this->version_has_room( $state, $version, $bytes ) ) {
			return;
		}

		$state['pending'][ $version ][ $hash ] = $bytes;
		$state['queue'][ $version ][ $hash ]   = $results;
		$state['ttl']                          = $this->get_object_cache_ttl();
		self::hook_object_cache_shutdown();
	}

	/**
	 * Returns a cached query result, from this request's cache or the persistent object cache.
	 *
	 * @param string $key           Cache key (the SQL or query args).
	 * @param mixed  $default_value Returned on a miss.
	 * @return mixed
	 */
	public function get_from_cache( $key, $default_value = null ) {
		if ( ! $this->use_cache ) {
			return $default_value;
		}
		if ( isset( $this->cache[ $key ] ) ) {
			return $this->cache[ $key ];
		}
		if ( ! $this->query_cache_is_shared() ) {
			return $default_value;
		}
		$version = $this->get_cache_version();
		if ( null === $version ) {
			return $default_value;
		}
		$cached = self::backend_get( md5( $key ) . '_v' . $version, $this->object_cache_group );
		if ( false !== $cached && ( is_array( $cached ) || is_object( $cached ) ) ) {
			$this->cache[ $key ] = $cached;
			return $cached;
		}
		return $default_value;
	}

	/**
	 * Invalidates this mapper's query cache after a write.
	 *
	 * Deletes the group's version key so no request reads results cached before the write (the
	 * next version is created at shutdown), deletes the entries of the version this request
	 * retired (GH #1115: they used to sit in the cache until their TTL), and keeps the rest of
	 * this request off the persistent cache for the group.
	 *
	 * Only deletes are sent here: a full `noeviction` Redis accepts them, while a refused set
	 * would make Redis Object Cache drop every later command of the request, including the
	 * rotation of the next group this request writes.
	 *
	 * @return void
	 */
	public function flush_query_cache() {
		$this->cache              = [];
		$this->cache_version_memo = null;
		if ( empty( $this->object_cache_group ) ) {
			return;
		}

		$group            = $this->object_cache_group;
		$ver_key          = $group . '_ver';
		$state            = &self::object_cache_state( $group );
		$first_write      = ! $state['written'];
		$state['written'] = true;

		// What this request queued for the group was read before the write.
		$state['pending'] = [];
		$state['queue']   = [];
		$this->request_cache_version();

		// The version rotates even when the persistent cache is filtered off, so entries stored
		// before that are not served once it is back on.
		// Forced reads here and at shutdown: persistent backends answer a key this request already
		// read from their in-request copy, which misses another request's rotation.
		$retired = $first_write ? self::backend_get( $ver_key, $group, true ) : false;
		self::backend_delete( [ $ver_key ], $group, true );

		$keys = [];

		if ( is_string( $retired ) && '' !== $retired ) {
			// Each slot holds at least one entry, so the entry cap also bounds the slots read here.
			$slots     = min( (int) self::backend_get( self::object_cache_meta_key( $group, $retired, 'n' ), $group, true ), $this->object_cache_caps()[0], 10000 );
			$slot_keys = [];
			for ( $slot = 1; $slot <= $slots; $slot++ ) {
				$slot_keys[] = self::object_cache_meta_key( $group, $retired, 'idx' . $slot );
			}
			foreach ( self::backend_get_multiple( $slot_keys, $group ) as $hashes ) {
				if ( is_array( $hashes ) ) {
					foreach ( array_keys( $hashes ) as $hash ) {
						$keys[] = $hash . '_v' . $retired;
					}
				}
			}
			// The counters are left to expire: deleting one could let a late request's
			// wp_cache_incr() recreate it without a TTL on backends that allow that.
			$keys = array_merge( $keys, $slot_keys );
		}

		if ( $keys ) {
			self::backend_delete( array_values( array_unique( $keys ) ), $group );
		}
	}

	/**
	 * Writes what this request queued for the persistent cache: the version keys it needs, then
	 * its entries and their slot in the version's index, so the next write can delete them.
	 * Entries stored under a version that was retired meanwhile are deleted again.
	 *
	 * The slot is written before the version is checked: a write that rotated the version before
	 * that check is caught by it, and one that rotated after it reads the slot when it reclaims.
	 *
	 * Hooked late to shutdown, which WordPress runs before wp_cache_close(), so writes made by
	 * other shutdown callbacks have rotated their versions first.
	 *
	 * @internal
	 * @return void
	 */
	public static function record_object_cache_index() {
		foreach ( self::$object_cache_state as $state_key => $state ) {
			self::$object_cache_state[ $state_key ]['pending']       = [];
			self::$object_cache_state[ $state_key ]['queue']         = [];
			self::$object_cache_state[ $state_key ]['needs_version'] = false;

			// Keys are namespaced per site, and after switch_to_blog() these belong to another one.
			// The rows stay cached for this request only.
			if ( (int) explode( ':', $state_key, 2 )[0] !== get_current_blog_id() ) {
				continue;
			}

			$group = $state['group'];
			$ttl   = (int) $state['ttl'];
			if ( $state['needs_version'] ) {
				// Fails when another request created it first, which is as good.
				self::backend_add( $group . '_ver', wp_generate_uuid4(), $group, (int) $state['ver_ttl'] );
			}

			foreach ( $state['queue'] as $version => $entries ) {
				$hashes = [];
				foreach ( $entries as $hash => $rows ) {
					if ( self::backend_set( $hash . '_v' . $version, $rows, $group, $ttl ) ) {
						$hashes[ $hash ] = $state['pending'][ $version ][ $hash ];
					}
				}
				if ( ! $hashes ) {
					continue;
				}
				$keys = [];
				foreach ( array_keys( $hashes ) as $hash ) {
					$keys[] = $hash . '_v' . $version;
				}

				$slot_key = '';
				$slot     = self::backend_incr( self::object_cache_meta_key( $group, $version, 'n' ), 1, $group, $ttl );
				if ( $slot > 0 ) {
					$slot_key = self::object_cache_meta_key( $group, $version, 'idx' . $slot );
					self::backend_set( $slot_key, $hashes, $group, $ttl );
				}
				self::backend_incr( self::object_cache_meta_key( $group, $version, 'entries' ), count( $hashes ), $group, $ttl );
				self::backend_incr( self::object_cache_meta_key( $group, $version, 'bytes' ), (int) array_sum( $hashes ), $group, $ttl );

				if ( self::backend_get( $group . '_ver', $group, true ) !== $version ) {
					if ( $slot_key ) {
						$keys[] = $slot_key;
					}
					self::backend_delete( $keys, $group );
				}
			}
		}
	}

	/**
	 * Forgets this request's object cache bookkeeping after recording it, as if a new request
	 * began. For processes that model several requests in one, such as tests.
	 *
	 * @internal
	 * @return void
	 */
	public static function reset_object_cache_state() {
		self::record_object_cache_index();
		self::$object_cache_state  = [];
		self::$object_cache_failed = false;
	}

	/**
	 * Whether this mapper may use the persistent object cache.
	 *
	 * @return bool
	 */
	protected function persistent_cache_enabled(): bool {
		if ( empty( $this->object_cache_group ) || self::$object_cache_failed ) {
			return false;
		}
		$enabled = ! ( defined( 'NGG_DISABLE_PERSISTENT_OBJECT_CACHE' ) && NGG_DISABLE_PERSISTENT_OBJECT_CACHE );

		/**
		 * Filters whether NextGEN keeps gallery data in the persistent object cache (Redis,
		 * Memcached) between page loads. When false, it is cached for the current request only.
		 *
		 * @param bool   $enabled Default true; false when NGG_DISABLE_PERSISTENT_OBJECT_CACHE is set.
		 * @param string $group   Object cache group, e.g. ngg_images.
		 */
		return (bool) apply_filters( 'ngg_use_persistent_object_cache', $enabled, $this->object_cache_group );
	}

	/**
	 * Reads a key of this mapper's group from the persistent object cache.
	 *
	 * @param string $key Cache key.
	 * @return mixed False on a miss, or when the persistent cache is off or failing.
	 */
	protected function persistent_cache_get( $key ) {
		return $this->persistent_cache_enabled() ? self::backend_get( $key, $this->object_cache_group ) : false;
	}

	/**
	 * Writes a key of this mapper's group to the persistent object cache.
	 *
	 * @param string $key   Cache key.
	 * @param mixed  $value Value.
	 * @param int    $ttl   TTL in seconds.
	 * @return bool
	 */
	protected function persistent_cache_set( $key, $value, $ttl ) {
		return self::request_stores_in_object_cache() && $this->persistent_cache_enabled() && self::backend_set( $key, $value, $this->object_cache_group, (int) $ttl );
	}

	/**
	 * Deletes keys of this mapper's group from the object cache, whether or not it is enabled, and
	 * even after the backend has failed in this request: an invalidation is always attempted.
	 *
	 * @param string ...$keys Cache keys.
	 * @return void
	 */
	protected function persistent_cache_delete( ...$keys ) {
		if ( ! empty( $this->object_cache_group ) ) {
			self::backend_delete( $keys, $this->object_cache_group, true );
		}
	}

	/**
	 * TTL for this mapper's object cache entries.
	 *
	 * @return int
	 */
	protected function get_object_cache_ttl(): int {
		$default = (int) $this->object_cache_ttl > 0 ? (int) $this->object_cache_ttl : HOUR_IN_SECONDS;

		/**
		 * Filters how long NextGEN DataMapper query results stay in the object cache.
		 *
		 * @param int    $ttl   TTL in seconds; values below 1 are ignored.
		 * @param string $group Object cache group, e.g. ngg_images.
		 */
		$ttl = (int) apply_filters( 'ngg_object_cache_ttl', $default, $this->object_cache_group );
		return $ttl > 0 ? $ttl : $default;
	}

	/**
	 * Whether query results are read from and stored in the persistent cache right now: never
	 * after this request wrote the group, which would otherwise spread entries over every
	 * version its writes create and could read a stale version if rotating it failed.
	 *
	 * @return bool
	 */
	private function query_cache_is_shared(): bool {
		return $this->persistent_cache_enabled() && ! self::object_cache_state( $this->object_cache_group )['written'];
	}

	/**
	 * Whether a key outside the versioned query cache may be stored as soon as it is read: only in
	 * GET and HEAD requests (WP-CLI reports GET). Requests that save gallery data read it first;
	 * if a full Redis refused one of those stores, Redis Object Cache would send nothing more to
	 * Redis in that request, and the save's invalidation would never reach it.
	 *
	 * @return bool
	 */
	private static function request_stores_in_object_cache(): bool {
		// WP_REST_Server lets both overrides turn a GET into a write.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Only compared with a fixed list.
		$methods = [
			isset( $_SERVER['REQUEST_METHOD'] ) ? wp_unslash( $_SERVER['REQUEST_METHOD'] ) : 'GET', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Compared with a fixed list below.
			isset( $_GET['_method'] ) ? wp_unslash( $_GET['_method'] ) : 'GET', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Compared with a fixed list below.
			isset( $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ) ? wp_unslash( $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ) : 'GET', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Compared with a fixed list below.
		];
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		foreach ( $methods as $method ) {
			if ( ! is_string( $method ) || ! in_array( strtoupper( $method ), [ 'GET', 'HEAD' ], true ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Whether a version of this group can take another entry of $bytes within its caps.
	 *
	 * @param array  $state   This group's request state.
	 * @param string $version Cache version.
	 * @param int    $bytes   Serialized size of the entry.
	 * @return bool
	 */
	private function version_has_room( array &$state, string $version, int $bytes ): bool {
		$group = $this->object_cache_group;
		if ( ! isset( $state['held'][ $version ] ) ) {
			$entries_key               = self::object_cache_meta_key( $group, $version, 'entries' );
			$bytes_key                 = self::object_cache_meta_key( $group, $version, 'bytes' );
			$held                      = self::backend_get_multiple( [ $entries_key, $bytes_key ], $group );
			$state['held'][ $version ] = [ (int) ( $held[ $entries_key ] ?? 0 ), (int) ( $held[ $bytes_key ] ?? 0 ) ];
		}
		$pending = $state['pending'][ $version ] ?? [];
		$entries = $state['held'][ $version ][0] + count( $pending ) + 1;
		$total   = $state['held'][ $version ][1] + (int) array_sum( $pending ) + $bytes;

		list( $max_entries, $max_bytes ) = $this->object_cache_caps();

		return $entries <= $max_entries && $total <= $max_bytes;
	}

	/**
	 * Caps on what one cache version of this group may hold.
	 *
	 * @return int[] [ entries, bytes ]
	 */
	private function object_cache_caps(): array {
		$group = $this->object_cache_group;

		/**
		 * Filters how many query results one cache version of a NextGEN object cache group may hold.
		 *
		 * @param int    $max   Default 1000.
		 * @param string $group Object cache group, e.g. ngg_images.
		 */
		$max_entries = (int) apply_filters( 'ngg_object_cache_max_entries', self::OBJECT_CACHE_MAX_ENTRIES, $group );

		/**
		 * Filters how many serialized bytes one cache version of a NextGEN object cache group may hold.
		 *
		 * @param int    $max   Default 16 MB.
		 * @param string $group Object cache group, e.g. ngg_images.
		 */
		$max_bytes = (int) apply_filters( 'ngg_object_cache_max_bytes', self::OBJECT_CACHE_MAX_BYTES, $group );

		return [ $max_entries, $max_bytes ];
	}

	/**
	 * This request's bookkeeping for a group on the current site.
	 *
	 * @param string $group Object cache group.
	 * @return array
	 */
	private static function &object_cache_state( string $group ): array {
		$state_key = get_current_blog_id() . ':' . $group;
		if ( ! isset( self::$object_cache_state[ $state_key ] ) ) {
			self::$object_cache_state[ $state_key ] = [
				'group'         => $group,
				'written'       => false,
				'pending'       => [],
				'queue'         => [],
				'needs_version' => false,
				'held'          => [],
				'ttl'           => HOUR_IN_SECONDS,
				'ver_ttl'       => DAY_IN_SECONDS,
			];
		}
		return self::$object_cache_state[ $state_key ];
	}

	/**
	 * Key of a version's bookkeeping: its slot counter ("n"), a slot ("idx<n>": [ md5 => bytes ]
	 * of one request's entries), or its "entries" / "bytes" totals.
	 *
	 * @param string $group   Object cache group.
	 * @param string $version Cache version.
	 * @param string $name    Which key.
	 * @return string
	 */
	private static function object_cache_meta_key( string $group, string $version, string $name ): string {
		return $group . '_' . $name . '_v' . $version;
	}

	/**
	 * Registers record_object_cache_index() on shutdown, once.
	 *
	 * @return void
	 */
	private static function hook_object_cache_shutdown() {
		if ( ! self::$object_cache_shutdown_hooked ) {
			self::$object_cache_shutdown_hooked = true;
			add_action( 'shutdown', [ self::class, 'record_object_cache_index' ], PHP_INT_MAX );
		}
	}

	/**
	 * Wraps wp_cache_get(); a throwing backend reads as a miss.
	 *
	 * @param string $key   Cache key.
	 * @param string $group Object cache group.
	 * @param bool   $force Read the backend, not the copy this request already holds.
	 * @return mixed
	 */
	private static function backend_get( string $key, string $group, bool $force = false ) {
		if ( self::$object_cache_failed ) {
			return false;
		}
		try {
			return wp_cache_get( $key, $group, $force );
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
			return false;
		}
	}

	/**
	 * Wraps wp_cache_set(); a throwing backend reads as a failed write.
	 *
	 * @param string $key   Cache key.
	 * @param mixed  $value Value.
	 * @param string $group Object cache group.
	 * @param int    $ttl   TTL in seconds.
	 * @return bool
	 */
	private static function backend_set( string $key, $value, string $group, int $ttl ): bool {
		if ( self::$object_cache_failed ) {
			return false;
		}
		try {
			return (bool) wp_cache_set( $key, $value, $group, $ttl );
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
			return false;
		}
	}

	/**
	 * Wraps wp_cache_add(); a throwing backend reads as a failed write.
	 *
	 * @param string $key   Cache key.
	 * @param mixed  $value Value.
	 * @param string $group Object cache group.
	 * @param int    $ttl   TTL in seconds.
	 * @return bool
	 */
	private static function backend_add( string $key, $value, string $group, int $ttl ): bool {
		if ( self::$object_cache_failed ) {
			return false;
		}
		try {
			return (bool) wp_cache_add( $key, $value, $group, $ttl );
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
			return false;
		}
	}

	/**
	 * Wraps wp_cache_get_multiple(); a throwing backend reads as all misses.
	 *
	 * @param string[] $keys  Cache keys.
	 * @param string   $group Object cache group.
	 * @return array key => value, false for a miss.
	 */
	private static function backend_get_multiple( array $keys, string $group ): array {
		if ( self::$object_cache_failed || ! $keys ) {
			return [];
		}
		try {
			return (array) wp_cache_get_multiple( $keys, $group );
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
			return [];
		}
	}

	/**
	 * Atomically adds $offset to a counter, creating it with a TTL first: Redis Object Cache's
	 * incr() would otherwise create a missing key that never expires.
	 *
	 * @param string $key    Cache key.
	 * @param int    $offset Amount to add.
	 * @param string $group  Object cache group.
	 * @param int    $ttl    TTL in seconds for a new counter.
	 * @return int The new value, or 0 when the backend did not count.
	 */
	private static function backend_incr( string $key, int $offset, string $group, int $ttl ): int {
		if ( self::$object_cache_failed ) {
			return 0;
		}
		try {
			wp_cache_add( $key, 0, $group, $ttl );
			$value = wp_cache_incr( $key, $offset, $group );
			return is_numeric( $value ) ? (int) $value : 0;
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
			return 0;
		}
	}

	/**
	 * Deletes keys; errors are swallowed.
	 *
	 * @param string[] $keys  Cache keys.
	 * @param string   $group Object cache group.
	 * @param bool     $force Try even after the backend has failed in this request.
	 * @return void
	 */
	private static function backend_delete( array $keys, string $group, bool $force = false ) {
		if ( ( self::$object_cache_failed && ! $force ) || ! $keys ) {
			return;
		}
		try {
			if ( function_exists( 'wp_cache_delete_multiple' ) ) {
				wp_cache_delete_multiple( $keys, $group );
			} else {
				foreach ( $keys as $key ) {
					wp_cache_delete( $key, $group );
				}
			}
		} catch ( \Throwable $e ) {
			self::object_cache_failed( $e );
		}
	}

	/**
	 * Takes the persistent layer out for the rest of the request after the backend threw
	 * (e.g. Redis "OOM command not allowed"), so a full cache degrades to database reads.
	 *
	 * @param \Throwable $e What the backend threw.
	 * @return void
	 */
	private static function object_cache_failed( \Throwable $e ) {
		if ( ! self::$object_cache_failed && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug-only notice of a degraded cache.
			error_log( 'NextGEN Gallery: the object cache failed (' . $e->getMessage() . '); gallery data is read from the database for the rest of this request.' );
		}
		self::$object_cache_failed = true;
	}

	/**
	 * Used to clean column or table names in a SQL query
	 *
	 * @param string $val
	 * @return string
	 */
	public function _clean_column( $val ) {
		// Security fix (SQLi): replace blacklist with identifier whitelist. Only allow [A-Za-z0-9_] to prevent injection into ORDER BY/column contexts.
		return preg_replace( '/[^A-Za-z0-9_]/', '', (string) $val );
	}

	/**
	 * Notes that a particular columns is serialized, and should be deserialized when converted to an entity
	 *
	 * @param string $column
	 */
	public function add_serialized_column( $column ) {
		$this->_serialized_columns[] = $column;
	}

	/**
	 * Deserializes columns for an object
	 *
	 * @param object $obj
	 * @throws \Exception When deserialization fails
	 */
	public function deserialize_columns( $obj ) {
		foreach ( $this->_serialized_columns as $column ) {
			if ( isset( $obj->$column ) && is_string( $obj->$column ) ) {
				$obj->$column = \Imagely\NGG\Util\Serializable::unserialize( $obj->$column );
			}
		}
	}

	/**
	 * Finds the first entity matching the conditions.
	 *
	 * @param array $conditions (optional)
	 * @return null|object
	 */
	public function find_first( $conditions = [] ) {
		$results = $this->select()->where_and( $conditions )->limit( 1, 0 )->run_query();
		if ( $results ) {
			return $this->convert_to_model( $results[0] );
		} else {
			return null;
		}
	}

	/**
	 * Finds all entities matching the conditions.
	 *
	 * @param array $conditions (optional)
	 * @return array
	 */
	public function find_all( $conditions = [] ) {
		$results = $this->select()->where_and( $conditions )->run_query();
		if ( $results ) {
			foreach ( $results as &$result ) {
				$result = $this->convert_to_model( $result );
			}
		}

		return $results;
	}

	/**
	 * Filters the query:
	 * array("post_title = %s", "Foo")
	 * OR
	 * array(
	 *     array("post_title = %s", "Foo")
	 * )
	 *
	 * @param array $conditions (optional)
	 * @return self
	 */
	public function where_and( $conditions = [] ) {
		return $this->_where( $conditions, 'AND' );
	}

	/**
	 * Adds WHERE conditions to the query.
	 *
	 * @param array $conditions (optional)
	 * @return self
	 */
	public function where( $conditions = [] ) {
		return $this->_where( $conditions, 'AND' );
	}

	/**
	 * Parses the where clauses. They could look like the following:
	 * array(
	 *  "post_id = 1"
	 *  array("post_id = %d", 1),
	 * )
	 *
	 * Or simply "post_id = 1"
	 *
	 * @param array|string $conditions
	 * @param string       $operator
	 * @return self
	 */
	public function _where( $conditions, $operator ) {
		$where_clauses = [];

		// If conditions is not an array, make it one.
		if ( ! is_array( $conditions ) ) {
			$conditions = [ $conditions ];
		} elseif ( ! empty( $conditions ) && ! is_array( $conditions[0] ) ) {
			// Just a single condition was passed, but with a bind.
			$conditions = [ $conditions ];
		}

		// Iterate through each condition.
		foreach ( $conditions as $condition ) {
			if ( is_string( $condition ) ) {
				$clause = $this->_parse_where_clause( $condition );
				if ( $clause ) {
					$where_clauses[] = $clause;
				}
			} else {
				$clause = array_shift( $condition );
				$clause = $this->_parse_where_clause( $clause, $condition );
				if ( $clause ) {
					$where_clauses[] = $clause;
				}
			}
		}

		// Add where clause to query.
		if ( $where_clauses ) {
			$this->add_where_clause( $where_clauses, $operator );
		}

		return $this;
	}

	/**
	 * Parses a where clause and returns an associative array
	 * representing the query
	 *
	 * E.g. parse_where_clause("post_title = %s", "Foo Bar")
	 *
	 * @global wpdb $wpdb
	 * @param string $condition
	 * @return array
	 */
	public function _parse_where_clause( $condition ) {
		$column   = '';
		$operator = '';
		$value    = '';
		$numeric  = true;

		// Substitute any placeholders.
		global $wpdb;
		$binds = func_get_args();
		$binds = isset( $binds[1] ) ? $binds[1] : []; // first argument is the condition.

		// Multi-value binds (the IN / BETWEEN forms) are pre-quoted below, so the un-escaping
		// step further down must skip them.
		$has_list_bind = false;

		foreach ( $binds as &$bind ) {

			// A bind could be an array, used for the 'IN' operator
			// or a simple scalar value. We need to convert arrays
			// into scalar values.
			if ( is_object( $bind ) ) {
				$bind = (array) $bind;
			}

			if ( is_array( $bind ) && ! empty( $bind ) ) {
				$has_list_bind = true;
				foreach ( $bind as &$val ) {
					if ( ! is_numeric( $val ) ) {
						$val     = '"' . addslashes( $val ) . '"';
						$numeric = false;
					}
				}
				$bind = implode( ',', $bind );
			} elseif ( is_array( $bind ) && empty( $bind ) ) {
				$bind = 'NULL';
			} elseif ( ! is_numeric( $bind ) ) {
				$numeric = false;
			}
		}

		if ( $binds ) {
			// PHP-CS triggers a false positive on this; $condition is a string that contains the placeholders.
			//
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$condition = $wpdb->prepare( $condition, $binds );
		}

		// Parse the where clause. The column and operator are removed by offset rather than with
		// str_replace(): the value is already interpolated into $condition by this point, so an
		// unbounded replace also strips the column name and the operator out of the value itself.
		if ( preg_match( '/^[^\s]+/', $condition, $match ) ) {
			$column    = trim( $match[0] );
			$condition = substr( $condition, strlen( $match[0] ) );
		}

		if ( preg_match( '/(NOT )?IN|(NOT )?LIKE|(NOT )?BETWEEN|[=!<>]+/i', $condition, $match, PREG_OFFSET_CAPTURE ) ) {
			$matched_operator = $match[0][0];
			$operator_offset  = $match[0][1];
			$operator         = strtolower( trim( $matched_operator ) );
			$condition        = substr( $condition, 0, $operator_offset )
				. substr( $condition, $operator_offset + strlen( $matched_operator ) );
			$value            = trim( $condition );
		}

		// Values will automatically be quoted, so remove them
		// If the value is part of an IN clause or BETWEEN clause and
		// has multiple values, we attempt to split the values apart into an
		// array and iterate over them individually.
		// 'not in' / 'not between' must split too — otherwise the multi-value bind reaches
		// add_where_clause() as the single string "v1,v2,v3" and gets cast to (float) v1,
		// silently producing `col NOT IN (v1)` and losing every value past the first comma.
		if ( 'in' === $operator || 'not in' === $operator ) {
			$values = preg_split( "/'?\s?(,)\s?'?/i", $value );
		} elseif ( 'between' === $operator || 'not between' === $operator ) {
			$values = preg_split( "/'?\s?(AND)\s?'?/i", $value );
		}

		// If there's a single value, treat it as an array so that we can still iterate.
		if ( empty( $values ) ) {
			$values = [ $value ];
		}

		// A single scalar bind still carries the escaping prepare() applied above. Drivers that
		// escape again when they build SQL have to undo that first pass, so flag it for them
		// rather than un-escaping here: drivers that hand the value to WP_Query instead need it
		// left exactly as prepare() produced it.
		$prepared = ! empty( $binds ) && ! $has_list_bind;

		foreach ( $values as $index => $value ) {
			$value            = preg_replace( "/^(\()?'/", '', $value );
			$value            = preg_replace( "/'(\))?$/", '', $value );
			$values[ $index ] = $value;
		}

		if ( count( $values ) > 1 ) {
			$value = $values;
		}

		// Return the WP Query meta query parameters.
		$retval = [
			'column'   => $column,
			'value'    => $value,
			'compare'  => strtoupper( $operator ),
			'type'     => $numeric ? 'numeric' : 'string',
			'prepared' => $prepared,
		];

		return $retval;
	}

	/**
	 * Strips slashes from a string, object, or array recursively.
	 *
	 * @param mixed $stdObject_or_array_or_string The value to strip slashes from.
	 * @return mixed The value with slashes stripped.
	 */
	public function strip_slashes( $stdObject_or_array_or_string ) {
		/**
		 * Some objects have properties that are recursive objects. To avoid this we have to keep track of what objects
		 * we've already processed when we're running this method recursively.
		 */
		static $level             = 0;
		static $processed_objects = [];

		++$level;
		$processed_objects[] = $stdObject_or_array_or_string;

		if ( is_string( $stdObject_or_array_or_string ) ) {
			$stdObject_or_array_or_string = str_replace( "\\'", "'", str_replace( '\"', '"', str_replace( '\\\\', '\\', $stdObject_or_array_or_string ) ) );
		} elseif ( is_object( $stdObject_or_array_or_string ) ) {
			// phpcs:ignore WordPress.PHP.StrictInArray.MissingTrueStrict
			if ( ! in_array( $stdObject_or_array_or_string, $processed_objects ) ) {
				foreach ( get_object_vars( $stdObject_or_array_or_string ) as $key => $val ) {
					if ( $stdObject_or_array_or_string !== $val && '_mapper' !== $key ) {
						$stdObject_or_array_or_string->$key = $this->strip_slashes( $val );
					}
				}
				$processed_objects[] = $stdObject_or_array_or_string;
			}
		} elseif ( is_array( $stdObject_or_array_or_string ) ) {
			foreach ( $stdObject_or_array_or_string as $key => $val ) {
				if ( '_mixins' !== $key ) {
					$stdObject_or_array_or_string[ $key ] = $this->strip_slashes( $val );
				}
			}
		}

		--$level;
		if ( 0 === $level ) {
			$processed_objects = [];
		}

		return $stdObject_or_array_or_string;
	}

	/**
	 * Converts a stdObject entity to a model
	 *
	 * @param object      $stdObject
	 * @param string|bool $context (optional)
	 * @return object
	 * @throws \E_InvalidEntityException When entity conversion fails
	 */
	public function convert_to_model( $stdObject, $context = false ) {
		try {
			$this->_convert_to_entity( $stdObject );
		} catch ( \Exception $ex ) {
			throw new \E_InvalidEntityException( esc_html( $ex->getMessage() ) );
		}

		return $this->create( $stdObject );
	}

	/**
	 * Determines whether an object is actually a model
	 *
	 * @param mixed $obj
	 * @return bool
	 */
	public function is_model( $obj ) {
		return is_subclass_of( $obj, '\Imagely\NGG\DataMapper\Model' );
	}

	/**
	 * If a field has no value, then use the default value.
	 *
	 * @param mixed ...$args Variable arguments: first argument must be \stdClass|Model object.
	 * @throws \E_InvalidEntityException When object is not an object
	 */
	public function set_default_value( ...$args ) {
		$array         = null;
		$field         = null;
		$default_value = null;
		$obj           = $args[0] ?? null;

		// The first argument MUST be an object.
		if ( ! is_object( $obj ) ) {
			throw new \E_InvalidEntityException();
		}

		// Handle #1.
		if ( count( $args ) == 4 ) {
			list($obj, $array, $field, $default_value) = $args;
			if ( ! isset( $obj->{$array} ) || ! is_array( $obj->{$array} ) ) {
				$obj->{$array}           = [];
				$obj->{$array}[ $field ] = null;
			} else {
				$arr = &$obj->{$array};
				if ( ! isset( $arr[ $field ] ) ) {
					$arr[ $field ] = null;
				}
			}
			$array = &$obj->{$array};
			$value = &$array[ $field ];
			if ( $value === '' || is_null( $value ) ) {
				$value = $default_value;
			}
		} else {
			// Handle #2.
			list($obj, $field, $default_value) = $args;
			if ( ! isset( $obj->$field ) ) {
				$obj->$field = null;
			}
			$value = $obj->$field;
			if ( $value === '' || is_null( $value ) ) {
				$obj->$field = $default_value;
			}
		}
	}

	public function has_defined_column( $name ) {
		$columns = $this->_columns;
		return isset( $columns[ $name ] );
	}

	public function cast_columns( $entity ) {
		foreach ( $this->_columns as $key => $properties ) {
			$value         = property_exists( $entity, $key ) ? $entity->$key : null;
			$default_value = $properties['default_value'];
			if ( ! is_null( $value ) && $value !== $default_value ) {
				$column_type = $this->_columns[ $key ]['type'];
				if ( preg_match( '/varchar|text/i', $column_type ) ) {
					if ( ! is_array( $value ) && ! is_object( $value ) ) {
						$entity->$key = strval( $value );
					}
				} elseif ( preg_match( '/decimal|numeric|double|float/i', $column_type ) ) {
					$entity->$key = floatval( $value );
				} elseif ( preg_match( '/int/i', $column_type ) ) {
					$entity->$key = intval( $value );
				} elseif ( preg_match( '/bool/i', $column_type ) ) {
					$entity->$key = ( $value ? true : false );
				}
			} else {
				// Add property and default value.
				$entity->$key = $default_value;
			}
		}
		return $entity;
	}

	/**
	 * Finds a particular entry by id
	 *
	 * @param int|\stdClass|Model $entity
	 * @return null|object|Model
	 */
	public function find( $entity ) {
		$retval = null;

		// Get primary key of the entity.
		$pkey = $this->get_primary_key_column();
		if ( ! is_numeric( $entity ) ) {
			$entity = isset( $entity->$pkey ) ? intval( $entity->$pkey ) : false;
		}

		// If we have an entity ID, then get the record.
		if ( $entity ) {
			$results = $this->select()->where_and( [ "{$pkey} = %d", $entity ] )->limit( 1, 0 )->run_query();

			if ( $results ) {
				$retval = $this->convert_to_model( $results[0] );
			}
		}

		return $retval;
	}

	/**
	 * Converts a stdObject to an Entity
	 *
	 * @param \stdClass $entity
	 * @return object
	 */
	public function _convert_to_entity( $entity ) {
		// Add extra columns to entity.
		if ( isset( $entity->extras ) ) {
			$extras = $entity->extras;
			unset( $entity->extras );
			foreach ( explode( ',', $extras ) as $extra ) {
				if ( $extra ) {
					$parts = explode( '@@', $extra );
					if ( count( $parts ) === 2 ) { // Ensure we have exactly two parts.
						list( $key, $value ) = $parts;
						if ( $this->has_defined_column( $key ) && ! isset( $entity->$key ) && $key !== 'extras_post_id' ) {
							$entity->$key = $value;
						}
					}
				}
			}
		}

		// Cast custom_post_id as integer.
		if ( isset( $entity->extras_post_id ) ) {
			$entity->extras_post_id = intval( $entity->extras_post_id );
		} else {
			$entity->extras_post_id = 0;
		}

		// Add name of the id_field to the entity, and convert the ID to an integer.
		$entity->id_field = $this->get_primary_key_column();

		// Cast columns to their appropriate data type.
		$this->cast_columns( $entity );

		// Strip slashes.
		$this->strip_slashes( $entity );

		// Deserialize columns.
		$this->deserialize_columns( $entity );

		return $entity;
	}

	/**
	 * Creates a new model
	 *
	 * @param array $properties (optional)
	 * @return object
	 */
	public function create( $properties = [] ) {
		$entity = new \stdClass();
		foreach ( $properties as $key => $value ) {
			$entity->$key = $value;
		}

		return new $this->model_class( $entity );
	}

	/**
	 * Saves an entity
	 *
	 * @param \stdClass|Model $entity
	 * @return bool|int Resulting ID or false upon failure
	 * @throws \E_InvalidEntityException When entity is an array instead of object
	 */
	public function save( $entity ) {
		$retval = false;
		$model  = $entity;

		$this->flush_query_cache();

		if ( is_array( $entity ) ) {
			throw new \E_InvalidEntityException();
		} elseif ( ! $this->is_model( $entity ) ) {
			// We can work with what we have. But we need to ensure that we've got a model.
			$model = $this->convert_to_model( $entity );
		}

		/*
		 * Translating gallery, album and image text is a display concern, but a display request
		 * can still be the one that writes the row -- dynamic thumbnail generation loads an image
		 * on the front end, adds a size to its meta_data and saves the whole entity back
		 * (GH #1264). Whatever hydration translated is put back as the row stores it for the
		 * duration of the write, then restored to the entity the caller is holding.
		 */
		$restored_text = I18N::restore_untranslated_entity_text( $model );

		try {
			if ( ! is_array( $model->validation() ) ) {
				$retval = $this->save_entity( $model );
			}
		} finally {
			I18N::reapply_entity_translation( $model, $restored_text );
		}

		$this->flush_query_cache();

		return $retval;
	}

	/**
	 * Gets validation errors for the entity
	 *
	 * @param \stdClass|Model $entity
	 * @return array
	 */
	public function get_errors( $entity ) {
		$model = $entity;
		if ( ! $this->is_model( $entity ) ) {
			$model = $this->convert_to_model( $entity );
		}

		return $model->validation();
	}

	/**
	 * Sets default values for an entity.
	 *
	 * @param object $entity The entity object.
	 */
	public function set_defaults( $entity ) {}

	/**
	 * Defines a column for this mapper.
	 *
	 * @param string        $name          The column name.
	 * @param string        $type          The column type.
	 * @param string|number $default_value The default value.
	 * @param bool          $extra         Whether this is an extra column.
	 * @return void
	 */
	public function define_column( $name, $type, $default_value = null, $extra = false ) {
		$this->_columns[ $name ] = [
			'type'          => $type,
			'default_value' => $default_value,
			'extra'         => $extra,
		];
	}
}
