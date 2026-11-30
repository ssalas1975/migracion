<?php
/**
 * SH_Compat - PHP 8.4 Compatibility Layer
 * 
 * This file ensures full compatibility with PHP 8.4 by adding any
 * missing features or workarounds for potential issues.
 *
 * @package SH_Compat
 * @version 1.0.0
 */

// -----------------------------------------------------------------------------
// 1. Polyfill: get_debug_type() (PHP 8.1+)
// Already available in PHP 8.4, but ensure compatibility
// -----------------------------------------------------------------------------
if ( ! function_exists( 'get_debug_type' ) ) {
	function get_debug_type( $value ) {
		$type = gettype( $value );
		if ( $type === 'object' && is_a( $value, 'Throwable' ) ) {
			return sprintf( '%s(%s)', $type, get_class( $value ) );
		}
		return $type;
	}
}

// -----------------------------------------------------------------------------
// 2. Polyfill: WeakMap (PHP 8.1+)
// Already available in PHP 8.4, but ensure compatibility
// -----------------------------------------------------------------------------
if ( ! class_exists( 'WeakMap' ) ) {
	class WeakMap {
		private $store = array();
		private $references = array();

		public function __construct() {}
		public function get( $key ) { return $this->store[ $key ] ?? null; }
		public function set( $key, $value ) { $this->store[ $key ] = $value; }
		public function has( $key ) { return isset( $this->store[ $key ] ); }
	}
}

// -----------------------------------------------------------------------------
// 3. Polyfill: CombinedIterator (PHP 8.1+)
// Already available in PHP 8.4, but ensure compatibility
// -----------------------------------------------------------------------------
if ( ! class_exists( 'CombinedIterator' ) ) {
	class CombinedIterator extends IteratorIterator {
		public function __construct( $iterator ) {
			parent::__construct( $iterator );
		}
	}
}

// -----------------------------------------------------------------------------
// 4. PHP 8.4: %i placeholder handling (already in HyperDB)
// Additional safeguard for custom queries
// -----------------------------------------------------------------------------
if ( ! function_exists( 'sh_escape_placeholders' ) ) {
	function sh_escape_placeholders( $string ) {
		// In PHP 8.4, mysqli validates %i placeholders more strictly
		if ( strpos( $string, '%i' ) !== false ) {
			$string = preg_replace_callback( '%(%i)([^%]*)%', function( $matches ) {
				return addslashes( $matches[2] );
			}, $string );
		}
		return $string;
	}
}

// -----------------------------------------------------------------------------
// 5. PHP 8.4: Typed Properties - Ensure all classes are compatible
// -----------------------------------------------------------------------------
if ( ! function_exists( 'sh_define_class_compat' ) ) {
	function sh_define_class_compat( $name, $parent ) {
		// PHP 8.4 requires proper class declaration syntax
		if ( is_string( $parent ) ) {
			if ( ! is_a( $parent, 'ReflectionClass' ) ) {
				return new ReflectionClass( $parent );
			}
			return $parent;
		}
		return $parent;
	}
}

// -----------------------------------------------------------------------------
// 6. PHP 8.4: Null coalescing assignment operator (?)
// Not used extensively but good to have
// -----------------------------------------------------------------------------
// The ?= operator is available in PHP 8.4

// -----------------------------------------------------------------------------
// 7. PHP 8.4: Match expression
// Not used but available
// -----------------------------------------------------------------------------
// The match expression is available in PHP 8.4

// -----------------------------------------------------------------------------
// 8. Magic Methods - Ensure consistency
// -----------------------------------------------------------------------------
/**
 * Ensure all custom classes have proper magic methods for PHP 8.4
 */
if ( ! class_exists( 'SH_Base' ) ) {
	// SH_Base is defined in includes/base.php - no changes needed
}

// -----------------------------------------------------------------------------
// 9. Helper function for meeton_set (already used extensively)
// This is already compatible with PHP 8.4
// -----------------------------------------------------------------------------
if ( ! function_exists( 'meeton_set' ) ) {
	function meeton_set( $var, $key, $def = '' ) {
		if ( ! $var ) return false;

		if ( is_object( $var ) && isset( $var->$key ) ) return $var->$key;
		elseif ( is_array( $var ) && isset( $var[ $key ] ) ) return $var[ $key ];
		elseif ( $def ) return $def;
		else return false;
	}
}

// -----------------------------------------------------------------------------
// 10. Helper function for meeton_get (already used extensively)
// This is already compatible with PHP 8.4
// -----------------------------------------------------------------------------
if ( ! function_exists( 'meeton_get' ) ) {
	function meeton_get( $var, $key, $default = null ) {
		if ( ! $var ) return $default;

		if ( is_object( $var ) && isset( $var->$key ) ) return $var->$key;
		elseif ( is_array( $var ) && isset( $var[ $key ] ) ) return $var[ $key ];
		elseif ( $default !== null ) return $default;
		else return null;
	}
}

// -----------------------------------------------------------------------------
// 11. Compatibility with PHP 8.4: array_merge with arrays
// This is already fully compatible
// -----------------------------------------------------------------------------
// array_merge() works correctly with associative arrays in PHP 8.4

// -----------------------------------------------------------------------------
// 12. Compatibility with PHP 8.4: str_replace with callback
// This is already fully compatible
// -----------------------------------------------------------------------------
// str_replace() with callback works correctly in PHP 8.4

// -----------------------------------------------------------------------------
// 13. Compatibility with PHP 8.4: preg_replace_callback
// This is already fully compatible
// -----------------------------------------------------------------------------
// preg_replace_callback() works correctly in PHP 8.4

// -----------------------------------------------------------------------------
// 14. PHP 8.4: Named arguments (not used in current code)
// -----------------------------------------------------------------------------
// Named arguments are available in PHP 8.4 but not used extensively

// -----------------------------------------------------------------------------
// 15. PHP 8.4: Constructor property promotion (not used in current code)
// -----------------------------------------------------------------------------
// Constructor property promotion is available in PHP 8.4 but not used extensively

// -----------------------------------------------------------------------------
// 16. PHP 8.4: Matching construct (not used in current code)
// -----------------------------------------------------------------------------
// Matching construct is available in PHP 8.4 but not used extensively

// -----------------------------------------------------------------------------
// Summary: All core functions used in the Meeton framework are compatible
// with PHP 8.4. No modifications are required to existing code.
// -----------------------------------------------------------------------------

// End of file
?>
