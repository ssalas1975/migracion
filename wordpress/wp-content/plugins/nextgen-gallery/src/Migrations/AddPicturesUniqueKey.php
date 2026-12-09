<?php
/**
 * Migration adding the duplicate-image guard to existing pictures tables (#941).
 *
 * @package Imagely\NGG\Migrations
 */

namespace Imagely\NGG\Migrations;

use Imagely\NGG\Util\Installer;
use Imagely\NGG\Util\Schema;

/**
 * Adds UNIQUE KEY unique_gallery_filename (galleryid, filename(191)) to a pictures table that
 * already holds rows and has no such key.
 *
 * Since 4.5.0 (#989) a pictures table the installer creates gets the key straight away, while an
 * existing table without it is only recorded in ngg_pictures_guard_deferred. That population is
 * every site that came to 4.5.0+ from a release before 4.4.0, plus the sites where 4.4.0/4.4.1's
 * full-column key could not be built (MyISAM, and InnoDB ROW_FORMAT=COMPACT, at utf8mb4). Those
 * tables have no database-level guard against the Scan Folder race that created duplicate rows
 * in #781. This migration is what gives it to them.
 *
 * Four rules shape it, each the lesson of an earlier issue in this lineage:
 *
 * - It never runs inside the upgrade or on a page request. Installer::update() can run on any
 *   visitor's request, and an index build holding a MyISAM table lock inline there is the #934
 *   site-down mechanism. The installer only schedules a WP-Cron event (see schedule()); the work
 *   happens in that separate request, under its own lock, one attempt at a time.
 *
 * - It only blocks writers where the table is small enough for that to be brief. On InnoDB the
 *   key is built with ALGORITHM=INPLACE, LOCK=NONE, so reads and writes carry on while it builds.
 *   MyISAM (and any server that refuses online DDL) can only copy the table, which blocks writes
 *   for the whole build -- measured on a 1-CPU container at about 1 second for 40,000 rows and
 *   7-12 seconds for 165,000. Those tables are migrated automatically only up to
 *   MAX_BLOCKING_ROWS; a larger one is left alone and reported, and `wp ngg schema add-guard`
 *   migrates it when someone chooses to.
 *
 * - It never deletes a row. The key compares the first 191 characters under the column's
 *   collation, so two rows can collide under it while being distinct images: names differing
 *   only in letter case, or sharing their first 191 characters. Deleting one of them to make room
 *   for the key is the outcome #941 calls worse than doing nothing. When the build fails with a
 *   duplicate entry the table is left exactly as it was and the reason is reported.
 *
 * - Every outcome is recorded and every failure is reported. A missing guard used to be silent
 *   because dbDelta() never checks for errors. The state option says what happened, the weekly
 *   check-in and the system info report it, and a final failure goes to ngg_upgrade_error.
 *
 * Existing keys are never touched: a full-column key from 4.4.0/4.4.1, MariaDB's HASH variant of
 * it, and the prefixed key a fresh install gets all carry this name, and a table carrying it is
 * marked done without any ALTER.
 */
class AddPicturesUniqueKey {

	/**
	 * The index name. Shared with the fresh-install path in install.php and with telemetry.
	 */
	const KEY_NAME = 'unique_gallery_filename';

	/**
	 * How many characters of filename the key covers.
	 *
	 * The largest prefix that fits every configuration the plugin meets at utf8mb4: 191 * 4 = 764
	 * bytes, under InnoDB COMPACT's 767-byte column limit, and 8 + 764 = 772 bytes, under MyISAM's
	 * 1000-byte key limit. DataTypes\Image::validation() caps new filenames at 185 bytes, so for
	 * anything stored from now on the prefix discriminates exactly as a full-column key would.
	 */
	const FILENAME_PREFIX = 191;

	/**
	 * WP-Cron hook the migration runs on.
	 */
	const CRON_HOOK = 'ngg_add_pictures_unique_key';

	/**
	 * Holds the migration's state: status, attempts and the last error.
	 */
	const STATE_OPTION = 'ngg_pictures_guard_migration';

	/**
	 * The atomic lock row. Separate from the state so a stale lock can be reclaimed on its own.
	 */
	const LOCK_OPTION = 'ngg_pictures_guard_lock';

	/**
	 * Attempts before giving up on a failure that is not one of the final outcomes.
	 *
	 * Counted before the ALTER runs, so a request killed mid-build still spends one (#969).
	 */
	const MAX_ATTEMPTS = 3;

	/**
	 * Largest table migrated automatically where the build blocks writers.
	 *
	 * About one to two seconds of blocked writes on a slow host; see the class docblock.
	 */
	const MAX_BLOCKING_ROWS = 50000;

	/**
	 * Largest table migrated automatically with online DDL.
	 *
	 * Writers are not blocked there, but the build still costs a full read of the table and a
	 * sort, in one cron request.
	 */
	const MAX_ONLINE_ROWS = 1000000;

	/**
	 * Seconds the ALTER may wait for its table lock before giving up.
	 *
	 * While an ALTER waits for its metadata lock, every later statement on the table queues
	 * behind it. The default lock_wait_timeout is a year, so one long-running transaction would
	 * otherwise freeze the gallery for as long as it ran: measured on MySQL 5.7 and MariaDB 12.3,
	 * a reader behind the waiting ALTER waited the holder's full 18 seconds, and with this limit
	 * the ALTER gave up (1205, retried later) and the reader waited under the limit. Normal
	 * statements hold the lock for milliseconds, so a few seconds is enough to get it.
	 */
	const LOCK_WAIT_TIMEOUT = 3;

	/**
	 * Delay before a failed attempt is retried.
	 */
	const RETRY_DELAY = HOUR_IN_SECONDS;

	/**
	 * How long a scheduled attempt may be overdue before the site is told WP-Cron is not running.
	 */
	const OVERDUE_AFTER = DAY_IN_SECONDS;

	/**
	 * A lock older than this is from a request that died, and may be reclaimed.
	 *
	 * Shorter than RETRY_DELAY on purpose: the retry a dying request left queued must find its lock
	 * reclaimable when it runs.
	 */
	const LOCK_STALE_AFTER = 30 * MINUTE_IN_SECONDS;

	const STATUS_PENDING  = 'pending';
	const STATUS_DONE     = 'done';
	const STATUS_PRESENT  = 'present';
	const STATUS_ROWS     = 'skipped_rows';
	const STATUS_COLLIDES = 'skipped_duplicates';
	const STATUS_FAILED   = 'failed';
	const STATUS_DEDUPE   = 'skipped_dedupe';

	/**
	 * How many times nggallery_dedupe_pictures_table() tries before it gives up for good.
	 *
	 * Defined here, and read by that function, because this migration has to tell "the clean-up
	 * has not finished yet" from "the clean-up will never finish" -- the second leaves the key
	 * unbuildable, which is an outcome to report, not a wait.
	 */
	const DEDUPE_MAX_ATTEMPTS = 2;

	/**
	 * Statuses after which nothing runs automatically again.
	 *
	 * @var string[]
	 */
	const FINAL_STATUSES = [
		self::STATUS_DONE,
		self::STATUS_PRESENT,
		self::STATUS_ROWS,
		self::STATUS_COLLIDES,
		self::STATUS_FAILED,
		self::STATUS_DEDUPE,
	];

	/**
	 * Final statuses that leave the table without a guard, and so are reported.
	 *
	 * @var string[]
	 */
	const UNGUARDED_STATUSES = [
		self::STATUS_ROWS,
		self::STATUS_COLLIDES,
		self::STATUS_FAILED,
		self::STATUS_DEDUPE,
	];

	/**
	 * The fully prefixed pictures table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;

		return $wpdb->prefix . 'ngg_pictures';
	}

	/**
	 * The migration's recorded state, with every field present.
	 *
	 * The notice field is the exact text report() last put in ngg_upgrade_error, so a later success
	 * can take back that message and nothing else.
	 *
	 * @return array{status: string, attempts: int, error: string, rows: int, notice: string}
	 */
	public static function get_state() {
		$state = get_option( self::STATE_OPTION, [] );

		if ( ! is_array( $state ) ) {
			$state = [];
		}

		return [
			'status'   => isset( $state['status'] ) ? (string) $state['status'] : '',
			'attempts' => isset( $state['attempts'] ) ? (int) $state['attempts'] : 0,
			'error'    => isset( $state['error'] ) ? (string) $state['error'] : '',
			'rows'     => isset( $state['rows'] ) ? (int) $state['rows'] : 0,
			'notice'   => isset( $state['notice'] ) ? (string) $state['notice'] : '',
		];
	}

	/**
	 * The status alone, for the check-in, the system info and WP-CLI: one of the STATUS_*
	 * constants, or '' when the migration never had anything to do.
	 *
	 * A table the installer recorded as unguarded is 'pending' from that moment, before the first
	 * attempt has written any state -- reporting it as '' would read as "not needed".
	 *
	 * @return string
	 */
	public static function get_status() {
		$status = self::get_state()['status'];

		if ( '' === $status && get_option( 'ngg_pictures_guard_deferred' ) ) {
			return self::STATUS_PENDING;
		}

		return $status;
	}

	/**
	 * Whether the migration still has work to do.
	 *
	 * Needed only where the installer recorded an existing table without the guard, and only until
	 * it reaches a final status.
	 *
	 * @return bool
	 */
	public static function is_pending() {
		if ( ! get_option( 'ngg_pictures_guard_deferred' ) ) {
			return false;
		}

		return ! in_array( self::get_state()['status'], self::FINAL_STATUSES, true );
	}

	/**
	 * Forgets any earlier outcome, so the migration runs again.
	 *
	 * Called by the installer when it newly records a table without the guard. Without it, a key
	 * dropped after an earlier migration added it would leave a 'done' status that stops the
	 * migration from ever running again.
	 *
	 * @return void
	 */
	public static function reset() {
		delete_option( self::STATE_OPTION );
		wp_clear_scheduled_hook( self::CRON_HOOK );
	}

	/**
	 * Gives an outcome that left the table unguarded one more round of attempts.
	 *
	 * The installer calls this on every upgrade, right after report(). None of those outcomes is
	 * permanent: a failure may have been a busy moment, colliding names may have been renamed, a
	 * table may have shrunk. Without this, one bad cron request would leave the table unguarded for
	 * the life of the install. Bounded: MAX_ATTEMPTS per release, and the row limits still apply.
	 *
	 * The status goes back to pending but the notice stays, so the admin is not told the problem
	 * went away before an attempt has actually shown that it did.
	 *
	 * @return void
	 */
	public static function rearm() {
		if ( ! get_option( 'ngg_pictures_guard_deferred' ) ) {
			return;
		}

		if ( ! in_array( self::get_state()['status'], self::UNGUARDED_STATUSES, true ) ) {
			return;
		}

		self::save_state(
			[
				'status'   => self::STATUS_PENDING,
				'attempts' => 0,
			]
		);
	}

	/**
	 * Schedules the migration to run in a cron request, if it still has work to do.
	 *
	 * The installer calls this; it never runs the migration itself, because Installer::update()
	 * can run on a visitor's request (see the class docblock).
	 *
	 * An attempt still waiting a day after it was due means WP-Cron is not running here --
	 * DISABLE_WP_CRON with no system cron behind it, or a host that blocks the loopback request.
	 * The table would then stay unguarded with nothing said, which is the silence #941 is about,
	 * so the admin is told and given the WP-CLI command instead.
	 *
	 * @param int $delay Seconds from now.
	 * @return void
	 */
	public static function schedule( $delay = 0 ) {
		if ( ! self::is_pending() ) {
			return;
		}

		// The cron handler is only registered while NextGEN's scheduled tasks are on (nggallery.php,
		// like the #1107 relocation). With them off, a scheduled event would run with no handler,
		// be dropped by WP-Cron and leave the table unguarded in silence, so say so instead.
		if ( ! static::cron_enabled() ) {
			wp_clear_scheduled_hook( self::CRON_HOOK );
			self::record_notice( __( 'NextGEN Gallery: the duplicate-image guard has not been added to the images table, because NextGEN\'s scheduled tasks are turned off on this site (NGG_CRON_ENABLED). A site administrator can add it by running "wp ngg schema add-guard" with WP-CLI.', 'nggallery' ) );
			return;
		}

		$next = wp_next_scheduled( self::CRON_HOOK );

		if ( false === $next ) {
			wp_schedule_single_event( time() + max( 0, (int) $delay ), self::CRON_HOOK );
			return;
		}

		if ( $next < time() - self::OVERDUE_AFTER ) {
			self::record_notice( __( 'NextGEN Gallery: the duplicate-image guard is waiting to be added to the images table, but WordPress\'s scheduled tasks do not seem to run on this site. A site administrator can add it by running "wp ngg schema add-guard" with WP-CLI.', 'nggallery' ) );
		}
	}

	/**
	 * Whether NextGEN's scheduled tasks, and so this migration's cron handler, are on.
	 *
	 * @return bool
	 */
	protected static function cron_enabled() {
		return ! defined( 'NGG_CRON_ENABLED' ) || NGG_CRON_ENABLED;
	}

	/**
	 * The cron callback: one attempt, under the lock.
	 *
	 * @return void
	 */
	public static function run() {
		if ( ! self::is_pending() ) {
			return;
		}

		// WP-Cron removed this single event before calling us. If another request holds the lock
		// it may be one that is about to die, so keep a later attempt queued rather than leave the
		// table with nothing scheduled; one that finishes clears it again.
		if ( null === static::run_locked( false ) ) {
			static::schedule( self::RETRY_DELAY );
		}
	}

	/**
	 * Runs one attempt, holding the lock. The WP-CLI command calls this too.
	 *
	 * @param bool $manual A deliberate run (WP-CLI): ignores the row limits and the attempt bound.
	 * @return string|null The status the attempt left, or null if another request holds the lock.
	 */
	public static function run_locked( $manual ) {
		if ( ! self::take_lock() ) {
			return null;
		}

		try {
			return static::migrate( $manual );
		} finally {
			self::release_lock();
		}
	}

	/**
	 * Adds the key, or records why it was not added.
	 *
	 * Call through run_locked(): two concurrent builds of the same index are the one thing the
	 * lock exists to prevent.
	 *
	 * @param bool $manual A deliberate run (WP-CLI): ignores the row limits and the attempt bound.
	 * @return string The status this attempt left.
	 */
	public static function migrate( $manual = false ) {
		global $wpdb;

		$table = self::table();
		$state = self::get_state();

		// The database could not say whether the table is there; try again later.
		$exists = Schema::table_exists( $table );
		if ( null === $exists ) {
			return self::retry_later( 'NextGEN Gallery: could not check the images table before adding the duplicate-image guard.', $wpdb->last_error );
		}

		// A missing table is the installer's problem, and it reports it (ngg_schema_error). When
		// it creates the table, it adds the key itself.
		if ( false === $exists ) {
			return self::retry_later( 'NextGEN Gallery: could not add the duplicate-image guard because the images table does not exist.' );
		}

		$key_exists = self::key_exists();
		if ( null === $key_exists ) {
			return self::retry_later( 'NextGEN Gallery: could not check the images table before adding the duplicate-image guard.', $wpdb->last_error );
		}

		// Already guarded, by whatever created the key. Nothing to build.
		if ( $key_exists ) {
			return self::finish( self::STATUS_PRESENT );
		}

		// The key cannot be built while the duplicate rows #781 left are still there; the
		// installer's one-off cleanup removes them. While it still has attempts left this is a
		// wait, not an attempt: nothing was tried, and the installer runs the clean-up again on the
		// next upgrade. Once it has given up it never runs again, so waiting would leave the table
		// "pending" for ever -- that is an outcome, and it is reported.
		//
		// A manual run does not wait: an ALTER on a table that still holds duplicates fails with
		// 1062 and is reported like any collision, and nothing is deleted either way.
		if ( ! $manual && ! get_option( 'ngg_pictures_dedupe_done' ) ) {
			if ( (int) get_option( 'ngg_pictures_dedupe_attempts', 0 ) >= self::DEDUPE_MAX_ATTEMPTS ) {
				return self::finish( self::STATUS_DEDUPE );
			}

			self::save_state( array_merge( $state, [ 'status' => self::STATUS_PENDING ] ) );
			return self::STATUS_PENDING;
		}

		$info = static::table_info();
		if ( null === $info ) {
			return self::retry_later( 'NextGEN Gallery: could not read the images table before adding the duplicate-image guard.', $wpdb->last_error );
		}

		$online = 'innodb' === $info['engine'];
		$limit  = $online ? static::MAX_ONLINE_ROWS : static::MAX_BLOCKING_ROWS;

		if ( ! $manual && $info['rows'] > $limit ) {
			return self::finish( self::STATUS_ROWS, '', $info['rows'] );
		}

		// The bound, checked again here rather than only where a failure is recorded: an attempt
		// whose request was killed during the build never reaches retry_later(), so without this
		// the retry queued below would run a fourth, a fifth, ... build for ever.
		if ( ! $manual && $state['attempts'] >= self::MAX_ATTEMPTS ) {
			return self::finish( self::STATUS_FAILED, '' !== $state['error'] ? $state['error'] : __( 'NextGEN Gallery: the request adding the duplicate-image guard stopped before it finished.', 'nggallery' ) );
		}

		// Counted before the first statement that can fail, so an attempt whose request dies
		// mid-build is still inside the bound (#969).
		$state['attempts'] = $state['attempts'] + 1;
		$state['status']   = self::STATUS_PENDING;
		$state['rows']     = $info['rows'];
		self::save_state( $state );

		// And the retry is queued before the build, for the same reason: a host that kills the
		// cron request mid-ALTER (a PHP or proxy time limit on a large table) would otherwise leave
		// this attempt spent with nothing scheduled and nothing reported. Every outcome below
		// clears or replaces it; only a request that dies leaves it standing.
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_single_event( time() + self::RETRY_DELAY, self::CRON_HOOK );
		}

		$result = static::add_key( $online );

		// The server refused online DDL (MySQL 5.5, or a storage engine reported as InnoDB that
		// cannot build in place). The same build without it blocks writers, so it gets the
		// blocking limit.
		if ( $online && 'online_unsupported' === $result['outcome'] ) {
			if ( ! $manual && $info['rows'] > static::MAX_BLOCKING_ROWS ) {
				return self::finish( self::STATUS_ROWS, '', $info['rows'] );
			}

			$result = static::add_key( false );
		}

		switch ( $result['outcome'] ) {
			case 'added':
				// Read back rather than trusted: a drop-in or proxy can report success for a
				// statement it did not run.
				if ( true !== self::key_exists() ) {
					return self::retry_later( 'NextGEN Gallery: the duplicate-image guard was reported as added to the images table, but it is not there.', '', true );
				}

				return self::finish( self::STATUS_DONE );

			case 'exists':
				// Another request built it between the check above and this ALTER.
				return self::finish( self::STATUS_PRESENT );

			case 'duplicates':
				return self::finish( self::STATUS_COLLIDES, $result['error'], $info['rows'] );

			default:
				return self::retry_later( 'NextGEN Gallery: could not add the duplicate-image guard to the images table.', $result['error'], true );
		}
	}

	/**
	 * Runs the ALTER and classifies what happened.
	 *
	 * @param bool $online Build with ALGORITHM=INPLACE, LOCK=NONE.
	 * @return array{outcome: string, error: string} outcome is added, exists, duplicates,
	 *                                               online_unsupported or failed.
	 */
	protected static function add_key( $online ) {
		$table  = self::table();
		$key    = self::KEY_NAME;
		$prefix = (int) self::FILENAME_PREFIX;
		$sql    = "ALTER TABLE `{$table}` ADD UNIQUE KEY `{$key}` (galleryid, filename({$prefix}))";

		if ( $online ) {
			$sql .= ', ALGORITHM=INPLACE, LOCK=NONE';
		}

		// A request that loses its client mid-build would otherwise stop at the next output and
		// never record the result; the build itself carries on in the server either way.
		$ignore_abort = ignore_user_abort( true );

		$previous_timeout = self::set_lock_wait_timeout( self::LOCK_WAIT_TIMEOUT );

		// $wpdb->prepare() has no placeholder for identifiers. $table is the site's own prefixed
		// table name, and the key name and prefix length are this class's constants.
		$result = static::execute_alter( $sql );

		self::set_lock_wait_timeout( $previous_timeout );
		ignore_user_abort( $ignore_abort );

		if ( $result['succeeded'] ) {
			return [
				'outcome' => 'added',
				'error'   => '',
			];
		}

		return [
			'outcome' => self::classify_error( $result['errno'], $result['error'] ),
			'error'   => $result['error'],
		];
	}

	/**
	 * Sends the ALTER and reads its error before anything else can clear it.
	 *
	 * Its own method so the tests can stand in for the server's answers (1062, 1845) that the
	 * SQLite driver behind the Pest suite cannot produce without rolling back the test.
	 *
	 * @param string $sql The ALTER TABLE statement.
	 * @return array{succeeded: bool, errno: int, error: string}
	 */
	protected static function execute_alter( $sql ) {
		global $wpdb;

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.PreparedSQL.NotPrepared -- see add_key().
		$suppress = $wpdb->suppress_errors( true );
		$added    = $wpdb->query( $sql );
		$error    = (string) $wpdb->last_error;
		$errno    = self::last_errno();
		$wpdb->suppress_errors( $suppress );
		// phpcs:enable

		return [
			'succeeded' => false !== $added,
			'errno'     => false !== $added ? 0 : $errno,
			'error'     => false !== $added ? '' : $error,
		];
	}

	/**
	 * Maps a failed ALTER to an outcome.
	 *
	 * By error number where wpdb's handle exposes one, by message otherwise: a drop-in whose
	 * handle is not mysqli (SQLite, some proxies) has no number. The messages are MySQL's and
	 * MariaDB's English text; a server set to another language falls through to 'failed', which is
	 * retried and then reported, never treated as success.
	 *
	 * @param int    $errno Server error number, 0 when unknown.
	 * @param string $error Server error message.
	 * @return string
	 */
	public static function classify_error( $errno, $error ) {
		$error = (string) $error;

		// 1061 ER_DUP_KEYNAME: the key exists after all.
		if ( 1061 === $errno || false !== stripos( $error, 'Duplicate key name' ) ) {
			return 'exists';
		}

		// 1062 ER_DUP_ENTRY: rows that collide under the key.
		if ( 1062 === $errno || false !== stripos( $error, 'Duplicate entry' ) ) {
			return 'duplicates';
		}

		// 1845/1846 ER_ALTER_OPERATION_NOT_SUPPORTED(_REASON), and 1064 for a server that does
		// not know the ALGORITHM/LOCK clauses at all (MySQL 5.5).
		if ( in_array( $errno, [ 1845, 1846, 1064 ], true )
			|| false !== stripos( $error, 'is not supported' )
			|| ( 0 === $errno && false !== stripos( $error, 'ALGORITHM' ) ) ) {
			return 'online_unsupported';
		}

		return 'failed';
	}

	/**
	 * Whether the key exists, three-state.
	 *
	 * @return bool|null null when the database could not answer.
	 */
	public static function key_exists() {
		global $wpdb;

		if ( ! $wpdb->ready ) {
			return null;
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- must read the live schema.
		$count = $wpdb->get_var(
			$wpdb->prepare(
				'SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = %s AND index_name = %s',
				self::table(),
				self::KEY_NAME
			)
		);

		if ( ! empty( $wpdb->last_error ) || ! $wpdb->ready || null === $count ) {
			return null;
		}

		return (int) $count > 0;
	}

	/**
	 * The table's storage engine (lowercased) and approximate row count.
	 *
	 * TABLE_ROWS is exact on MyISAM and an estimate on InnoDB; either is enough to choose between
	 * building now and leaving the table alone, and an exact COUNT(*) on a large InnoDB table is a
	 * full index scan.
	 *
	 * @return array{engine: string, rows: int}|null null when it could not be read.
	 */
	protected static function table_info() {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- must read the live schema.
		$row = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT ENGINE AS engine, TABLE_ROWS AS table_rows FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = %s',
				self::table()
			)
		);

		if ( ! empty( $wpdb->last_error ) || ! $wpdb->ready || empty( $row ) ) {
			return null;
		}

		return [
			'engine' => strtolower( (string) $row->engine ),
			'rows'   => (int) $row->table_rows,
		];
	}

	/**
	 * Sets the session's lock_wait_timeout and returns the value it replaced.
	 *
	 * @param int|null $seconds New value; null leaves the session alone.
	 * @return int|null The previous value, or null if it could not be read or set.
	 */
	private static function set_lock_wait_timeout( $seconds ) {
		global $wpdb;

		// A MySQL/MariaDB session variable. Only touched on a real mysqli connection: a drop-in
		// (the SQLite one in particular) may reject the statement, and a failed statement there
		// can roll back the caller's transaction.
		$dbh = isset( $wpdb->dbh ) ? $wpdb->dbh : null;
		if ( null === $seconds || ! $dbh instanceof \mysqli ) {
			return null;
		}

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$suppress = $wpdb->suppress_errors( true );
		$previous = $wpdb->get_var( 'SELECT @@SESSION.lock_wait_timeout' );

		if ( null === $previous || ! empty( $wpdb->last_error ) ) {
			$wpdb->suppress_errors( $suppress );
			return null;
		}

		$set = $wpdb->query( $wpdb->prepare( 'SET SESSION lock_wait_timeout = %d', (int) $seconds ) );
		$wpdb->suppress_errors( $suppress );
		// phpcs:enable

		return false === $set ? null : (int) $previous;
	}

	/**
	 * The error number of the last statement, 0 when the handle does not expose one.
	 *
	 * @return int
	 */
	private static function last_errno() {
		global $wpdb;

		$dbh = isset( $wpdb->dbh ) ? $wpdb->dbh : null;

		if ( ! $dbh instanceof \mysqli ) {
			return 0;
		}

		try {
			// phpcs:ignore WordPress.DB.RestrictedFunctions.mysql_mysqli_errno -- wpdb has no API for the error number.
			return (int) mysqli_errno( $dbh );
		} catch ( \Throwable $e ) {
			return 0;
		}
	}

	/**
	 * Records a final outcome, and reports it if it leaves the table unguarded.
	 *
	 * @param string $status One of FINAL_STATUSES.
	 * @param string $error  The database error, if any.
	 * @param int    $rows   The table's row count, where it explains the outcome.
	 * @return string The status.
	 */
	private static function finish( $status, $error = '', $rows = 0 ) {
		$state = self::get_state();

		self::save_state(
			[
				'status' => $status,
				'error'  => (string) $error,
				'rows'   => (int) ( $rows ? $rows : $state['rows'] ),
			]
		);

		if ( in_array( $status, [ self::STATUS_DONE, self::STATUS_PRESENT ], true ) ) {
			// The table is guarded; it is no longer part of the population the installer left
			// behind, and the check-in should stop saying it is.
			delete_option( 'ngg_pictures_guard_deferred' );

			// And an earlier "could not add" notice is now false. ngg_upgrade_error is otherwise
			// only cleared at the next upgrade, so after `wp ngg schema add-guard` the admin would
			// go on reading that the guard is missing for a whole release.
			self::withdraw_notice();
		}

		wp_clear_scheduled_hook( self::CRON_HOOK );

		self::report();

		return $status;
	}

	/**
	 * Records a failure that may be retried, and schedules the retry while attempts remain.
	 *
	 * @param string $summary Complete sentence describing the failure.
	 * @param string $error   The database error, if any.
	 * @param bool   $counted Whether migrate() already counted this attempt (it does before the
	 *                        ALTER). A failure before that point -- a probe that could not answer
	 *                        -- is counted here, so it cannot retry forever either.
	 * @return string The status.
	 */
	private static function retry_later( $summary, $error = '', $counted = false ) {
		$state   = self::get_state();
		$message = '' !== (string) $error ? $summary . ' ' . $error : $summary;

		if ( ! $counted ) {
			++$state['attempts'];
		}

		self::save_state(
			[
				'status'   => self::STATUS_PENDING,
				'attempts' => $state['attempts'],
				'error'    => $message,
			]
		);

		if ( $state['attempts'] >= self::MAX_ATTEMPTS ) {
			return self::finish( self::STATUS_FAILED, $message );
		}

		wp_clear_scheduled_hook( self::CRON_HOOK );
		wp_schedule_single_event( time() + self::RETRY_DELAY, self::CRON_HOOK );

		return self::STATUS_PENDING;
	}

	/**
	 * Merges fields into the state option.
	 *
	 * @param array $changes Fields to change; the rest keep their recorded values.
	 * @return void
	 */
	private static function save_state( array $changes ) {
		update_option( self::STATE_OPTION, array_merge( self::get_state(), $changes ), false );
	}

	/**
	 * Reports a final outcome that leaves the table without a guard, via ngg_upgrade_error.
	 *
	 * Called when the outcome is reached and again by the installer on every later upgrade:
	 * Installer::update() deletes ngg_upgrade_error at the start of each upgrade pass, so a report
	 * written only once would disappear at the next release while the table is still unguarded.
	 * record_upgrade_error() drops an identical message, so repeating it cannot grow the option.
	 *
	 * @return void
	 */
	public static function report() {
		$message = self::report_message( self::get_state() );

		if ( '' === $message ) {
			return;
		}

		self::record_notice( $message );
	}

	/**
	 * Puts a message in ngg_upgrade_error and remembers it, so withdraw_notice() can take back
	 * exactly that message later.
	 *
	 * @param string $message Complete sentence(s).
	 * @return void
	 */
	private static function record_notice( $message ) {
		Installer::record_upgrade_error( $message );
		self::save_state( [ 'notice' => $message ] );
	}

	/**
	 * The notice report() records for a state, or '' when the state is not reported.
	 *
	 * @param array $state The state.
	 * @return string
	 */
	private static function report_message( array $state ) {
		if ( ! in_array( $state['status'], self::UNGUARDED_STATUSES, true ) ) {
			return '';
		}

		$message = self::describe( $state );

		// The database's own words name the colliding row or the failure, which is what support
		// needs to act on. A row-limit skip has none.
		if ( self::STATUS_ROWS !== $state['status'] && '' !== $state['error'] ) {
			$message .= ' ' . $state['error'];
		}

		return $message;
	}

	/**
	 * Removes the notice this migration last recorded, leaving any other message intact.
	 *
	 * @return void
	 */
	private static function withdraw_notice() {
		$message = self::get_state()['notice'];

		if ( '' === $message ) {
			return;
		}

		self::save_state( [ 'notice' => '' ] );

		$recorded = (string) get_option( 'ngg_upgrade_error', '' );

		if ( '' === $recorded || false === strpos( $recorded, $message ) ) {
			return;
		}

		$remaining = trim( preg_replace( '/\s{2,}/', ' ', str_replace( $message, '', $recorded ) ) );

		if ( '' === $remaining ) {
			delete_option( 'ngg_upgrade_error' );
			return;
		}

		update_option( 'ngg_upgrade_error', $remaining );
	}

	/**
	 * A sentence describing the state, for the notice, the system info and WP-CLI.
	 *
	 * @param array|null $state The state; the recorded one when null.
	 * @return string
	 */
	public static function describe( $state = null ) {
		$state = null === $state ? self::get_state() : $state;

		switch ( $state['status'] ) {
			case self::STATUS_DONE:
				return __( 'The duplicate-image guard was added to the images table.', 'nggallery' );

			case self::STATUS_PRESENT:
				return __( 'The images table already has the duplicate-image guard.', 'nggallery' );

			case self::STATUS_ROWS:
				return sprintf(
					/* translators: %s: number of images in the images table. */
					__( 'NextGEN Gallery: the images table holds %s images, too many to add the duplicate-image guard automatically without slowing the site down. A site administrator can add it by running "wp ngg schema add-guard" with WP-CLI.', 'nggallery' ),
					number_format_i18n( $state['rows'] )
				);

			case self::STATUS_COLLIDES:
				return __( 'NextGEN Gallery: the duplicate-image guard could not be added to the images table, because some images in the same gallery have file names it treats as the same (names that differ only in letter case, or share their first 191 characters). No images were changed.', 'nggallery' );

			case self::STATUS_FAILED:
				return sprintf(
					/* translators: %d: number of attempts. */
					__( 'NextGEN Gallery: gave up adding the duplicate-image guard to the images table after %d attempts.', 'nggallery' ),
					(int) $state['attempts']
				);

			case self::STATUS_DEDUPE:
				return __( 'NextGEN Gallery: the duplicate-image guard could not be added to the images table, because the clean-up of duplicate images it needs gave up before it finished. Once the duplicates are removed, a site administrator can add it by running "wp ngg schema add-guard" with WP-CLI.', 'nggallery' );

			case self::STATUS_PENDING:
				return __( 'The duplicate-image guard is waiting to be added to the images table.', 'nggallery' );

			default:
				return '';
		}
	}

	/**
	 * Takes the lock with a bare INSERT, so exactly one request gets it.
	 *
	 * Core's add_option() ends in INSERT ... ON DUPLICATE KEY UPDATE and reports success to every
	 * caller; MySQL rejecting the second plain INSERT on option_name is the atomic part. A lock
	 * left by a request that died is reclaimed by a DELETE whose WHERE decides staleness, so two
	 * requests cannot both read it as stale. Mirrors Util\Installer::can_do_upgrade().
	 *
	 * @return bool
	 */
	private static function take_lock() {
		global $wpdb;

		if ( self::insert_lock() ) {
			return true;
		}

		// $wpdb->prepare() has no placeholder for table identifiers; {$wpdb->options} is core's own.
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$reclaimed = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options}
				WHERE option_name = %s
					AND option_value REGEXP '^[0-9]+$'
					AND CAST( option_value AS UNSIGNED ) < %d",
				self::LOCK_OPTION,
				time() - self::LOCK_STALE_AFTER
			)
		);
		// phpcs:enable

		if ( ! $reclaimed ) {
			return false;
		}

		wp_cache_delete( self::LOCK_OPTION, 'options' );
		wp_cache_delete( 'alloptions', 'options' );

		return self::insert_lock();
	}

	/**
	 * The raw INSERT behind take_lock().
	 *
	 * @return bool
	 */
	private static function insert_lock() {
		global $wpdb;

		// Suppressed: a duplicate-key hit is the expected "someone else holds it".
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$suppress = $wpdb->suppress_errors( true );
		$inserted = $wpdb->query(
			$wpdb->prepare(
				"INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES ( %s, %s, 'no' )",
				self::LOCK_OPTION,
				(string) time()
			)
		);
		$wpdb->suppress_errors( $suppress );
		// phpcs:enable

		wp_cache_delete( self::LOCK_OPTION, 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		return false !== $inserted && $inserted > 0;
	}

	/**
	 * Releases the lock.
	 *
	 * @return void
	 */
	private static function release_lock() {
		delete_option( self::LOCK_OPTION );
	}
}
