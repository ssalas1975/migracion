<?php

namespace Imagely\NGG\Util;

/**
 * Natural ("Img2" before "Img10") ordering for image columns.
 *
 * MySQL orders varchars byte by byte, and the 5.6 baseline has no
 * REGEXP_REPLACE to build a natural key in SQL, so the order is resolved in
 * PHP and handed back to the query as an explicit id list.
 */
class NaturalSort {

	/**
	 * Pseudo order_by values mapped to the real nggpictures column they sort.
	 *
	 * @var array
	 */
	const COLUMNS = [
		'alttext_natural'  => 'alttext',
		'filename_natural' => 'filename',
	];

	/**
	 * Real column behind a natural pseudo value, or null when it is not one.
	 *
	 * @param string $order_by
	 * @return string|null
	 */
	public static function column( $order_by ) {
		$key = strtolower( (string) $order_by );

		return isset( self::COLUMNS[ $key ] ) ? self::COLUMNS[ $key ] : null;
	}

	/**
	 * Sorts rows or entities naturally by one of their properties.
	 *
	 * @param array       $rows
	 * @param string      $column
	 * @param string      $direction ASC|DESC.
	 * @param string|null $tiebreak  Numeric property deciding rows that compare equal.
	 * @return array
	 */
	public static function sort( array $rows, $column, $direction = 'ASC', $tiebreak = null ) {
		// The tiebreak is what keeps the order deterministic. strnatcasecmp alone returns 0 for
		// every row sharing a value -- and alttext is empty on most imported images -- which
		// would leave their order to the query plan, then pin that to distinct FIELD() slots.
		// usort is only stable on PHP 8, so the comparator has to be total on its own.
		usort(
			$rows,
			static function ( $a, $b ) use ( $column, $tiebreak ) {
				$cmp = strnatcasecmp( (string) $a->$column, (string) $b->$column );

				if ( 0 !== $cmp || null === $tiebreak ) {
					return $cmp;
				}

				return (int) $a->$tiebreak <=> (int) $b->$tiebreak;
			}
		);

		return 'DESC' === strtoupper( (string) $direction ) ? array_reverse( $rows ) : $rows;
	}

	/**
	 * Pins a prepared mapper's result order to the natural order of $column.
	 *
	 * Costs one extra id-only pass over the whole result set; the order is then
	 * applied with FIELD(), so any LIMIT/OFFSET added afterwards still pages an
	 * already correctly ordered set.
	 *
	 * @param \Imagely\NGG\DataMapper\TableDriver $mapper Query with its SELECT and WHERE already set.
	 * @param string                              $column Real column name, must come from self::COLUMNS.
	 * @param string                              $direction ASC|DESC.
	 * @return bool Whether an order was applied.
	 */
	public static function apply( $mapper, $column, $direction = 'ASC' ) {
		// SQLi hardening: $column is inlined in SELECT, so only our own values may reach it.
		if ( ! in_array( $column, self::COLUMNS, true ) ) {
			return false;
		}

		$key   = $mapper->get_primary_key_column();
		$table = $mapper->get_table_name();

		/**
		 * Filters how many images a gallery may hold before natural ordering gives up.
		 *
		 * The order is resolved in PHP, so the whole set has to be read before LIMIT applies.
		 * Past this many rows that read costs more than the wrong order is worth (#1314 fatalled
		 * at 1 GB on a 1.15M-image library), and the order degrades to the plain column.
		 *
		 * @param int $max Row ceiling.
		 */
		$max = max( 1, (int) apply_filters( 'ngg_natural_sort_max_images', 5000 ) );

		// Clone so the probe's SELECT/ORDER/LIMIT cannot leak into the real query. One row over
		// the ceiling is enough to know the set is too big — no second COUNT query.
		$probe                = clone $mapper;
		$probe->select_clause = "SELECT {$table}.{$key}, {$table}.{$column}";
		$probe->order_clauses = [];
		$probe->limit_clause  = 'LIMIT ' . ( $max + 1 );

		// Explicit SQL, because get_generated_query() staples GROUP_CONCAT over a postmeta join
		// onto every SELECT without count(). This probe wants two columns, not every image's
		// metadata: that join is half of what made #1314 and #1154 fatal on large galleries.
		$sql  = $probe->get_actual_generated_query( true );
		$rows = (array) $probe->run_query( $sql, false, true );

		if ( count( $rows ) > $max ) {
			return false;
		}

		$rows = self::sort( $rows, $column, $direction, $key );
		$ids  = array_filter(
			array_map(
				static function ( $row ) use ( $key ) {
					return (int) $row->$key;
				},
				$rows
			)
		);

		if ( ! $ids ) {
			return false;
		}

		$mapper->order_by( 'FIELD(' . $key . ', ' . implode( ',', $ids ) . ')' );

		// Any row the probe missed (inserted between the two queries) scores FIELD = 0, which
		// sorts first, so those rows tie at the head. Break the tie, or LIMIT/OFFSET can repeat
		// a row on one page and drop it from every other (#956).
		$mapper->order_by( $key, 'ASC' );

		return true;
	}
}
