<?php
/**
 * Preview, then confirm, for every change
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * A change runs in two calls. The first returns a preview and a signed token; the second
 * sends the same input with that token. The token is bound to the tool, the user, the
 * input and the record as it looked, so a different or stale change cannot reuse it.
 */
class Confirmation {

    const TOKEN_LIFETIME = 600;
    // A result is only read by a retry with a live token, so it is kept no longer than that.
    const RESULT_KEEP    = 2 * self::TOKEN_LIFETIME;
    const PREFIX         = 'etn_mcp_op_';

    /**
     * Preview a change, or run it when the token matches.
     *
     * @param string $name  Tool name.
     * @param array  $tool  Tool record.
     * @param array  $input Tool input, maybe with confirm_token.
     * @param int    $user  Who is asking.
     * @return mixed Preview, the tool's result, or a WP_Error.
     */
    public static function gate( string $name, array $tool, array $input, int $user ) {
        $token = (string) ( $input['confirm_token'] ?? '' );
        unset( $input['confirm_token'] );

        $current = isset( $tool['current'] ) ? call_user_func( $tool['current'], $input ) : null;
        if ( is_wp_error( $current ) ) {
            return new WP_Error( $current->get_error_code(), $current->get_error_code() . ': ' . $current->get_error_message() );
        }

        $claim = array(
            'tool'  => $name,
            'user'  => $user,
            'input' => self::hash( $input ),
            'state' => self::hash( $current ),
        );

        if ( '' === $token ) {
            return self::preview( $tool, $input, $current, $claim );
        }

        $checked = self::check( $token, $claim );
        if ( is_wp_error( $checked ) ) {
            return $checked;
        }

        return self::run_once( $token, $tool, $input );
    }

    /**
     * Remove every stored preview result, when AI apps are turned off.
     *
     * @return void
     */
    public static function forget_all() {
        global $wpdb;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- This module's own rows, which no API lists.
        foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( self::PREFIX ) . '%' ) ) as $name ) {
            delete_option( $name );
        }
    }

    /**
     * Remove stored results that no live token can read any more.
     *
     * @return void
     */
    public static function cleanup() {
        global $wpdb;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- This module's own rows, which no API lists.
        $rows = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s LIMIT 500", $wpdb->esc_like( self::PREFIX ) . '%' ) );
        foreach ( $rows as $row ) {
            $value = json_decode( $row->option_value, true );
            if ( ! is_array( $value ) || (int) ( $value['at'] ?? 0 ) < time() - self::RESULT_KEEP ) {
                delete_option( $row->option_name );
            }
        }
    }

    /**
     * What the user is asked to agree to.
     *
     * @param array      $tool    Tool record.
     * @param array      $input   Tool input.
     * @param mixed|null $current The record as it is now, when the tool changes one.
     * @param array      $claim   What the token is bound to.
     * @return array
     */
    private static function preview( array $tool, array $input, $current, array $claim ): array {
        $claim['exp'] = time() + self::TOKEN_LIFETIME;
        $body         = rtrim( strtr( base64_encode( (string) wp_json_encode( $claim ) ), '+/', '-_' ), '=' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- A token, not hidden code.

        $preview = array(
            'preview'       => true,
            'action'        => $tool['label'],
            'changes'       => $input,
            'confirm_token' => $body . '.' . self::sign( $body ),
            'expires_in'    => self::TOKEN_LIFETIME,
            'next'          => __( 'Nothing is saved yet. Show this to the user. If they agree, call this tool again with the same input and this confirm_token.', 'wp-event-solution' ),
        );
        if ( null !== $current ) {
            $preview['now'] = $current;
        }
        // Shown, but not part of the state the token is bound to: counts such as how many
        // attendees an email reaches move with every booking, and must not make a yes go stale.
        if ( isset( $tool['details'] ) ) {
            $details = call_user_func( $tool['details'], $input );
            if ( ! is_wp_error( $details ) ) {
                $preview['details'] = $details;
            }
        }
        if ( ! empty( $tool['effects'] ) ) {
            $preview['also_happens'] = $tool['effects'];
        }
        if ( ! empty( $tool['destructive'] ) ) {
            $preview['warning'] = __( 'This replaces what is saved now. The old values are not kept.', 'wp-event-solution' );
        }

        return Abilities::fit( $preview );
    }

    /**
     * Whether a token was issued for exactly this change, and is still fresh.
     *
     * @param string $token Token from the preview.
     * @param array  $claim What this call would bind.
     * @return true|WP_Error
     */
    private static function check( string $token, array $claim ) {
        $parts = explode( '.', $token );
        $body  = $parts[0] ?? '';
        $sent  = json_decode( (string) base64_decode( strtr( $body, '-_', '+/' ) ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- Reads our own token.

        $valid = 2 === count( $parts ) && hash_equals( self::sign( $body ), $parts[1] ) && is_array( $sent ) && time() <= (int) ( $sent['exp'] ?? 0 );
        $same  = $valid && $sent['tool'] === $claim['tool'] && (int) $sent['user'] === $claim['user'] && $sent['input'] === $claim['input'];

        if ( ! $same ) {
            return new WP_Error( 'confirm_invalid', 'confirm_invalid: ' . __( 'That confirmation is wrong, expired or for another change. Nothing was saved. Ask for a new preview.', 'wp-event-solution' ) );
        }

        // A stored result means this exact change already ran; run_once() returns it.
        if ( $sent['state'] !== $claim['state'] && ! get_option( self::PREFIX . md5( $token ) ) ) {
            return new WP_Error( 'changed', 'changed: ' . __( 'This changed after the preview. Nothing was saved. Ask for a new preview.', 'wp-event-solution' ) );
        }

        return true;
    }

    /**
     * Run a confirmed change once. A retry with the same token gets the first result.
     *
     * @param string $token Token from the preview.
     * @param array  $tool  Tool record.
     * @param array  $input Tool input.
     * @return mixed
     */
    private static function run_once( string $token, array $tool, array $input ) {
        $name = self::PREFIX . md5( $token );

        // INSERT IGNORE claims the row for exactly one call. add_option() is not enough: with a
        // stale object cache it writes ON DUPLICATE KEY UPDATE and would let a second call run.
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- A lock row, read back through get_option().
        $claimed = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'off')", $name, wp_json_encode( array( 'at' => time() ) ) ) );
        wp_cache_delete( 'notoptions', 'options' );
        wp_cache_delete( $name, 'options' );
        if ( 1 !== (int) $claimed ) {
            $done = json_decode( (string) get_option( $name ), true );

            return is_array( $done ) && array_key_exists( 'result', $done )
                ? $done['result']
                : new WP_Error( 'operation_in_progress', 'operation_in_progress: ' . __( 'This change is still running. Do not repeat it; check again in a minute.', 'wp-event-solution' ) );
        }

        $result = Abilities::run( $tool['run'], $input );
        if ( is_wp_error( $result ) ) {
            // The route refused it, so nothing was saved and a corrected retry may run.
            delete_option( $name );

            return $result;
        }

        update_option(
            $name,
            wp_json_encode(
                array(
                    'at'     => time(),
                    'result' => $result,
                )
            ),
            false
        );

        return $result;
    }

    /**
     * A stable hash of any value.
     *
     * @param mixed $value Value.
     * @return string
     */
    private static function hash( $value ): string {
        if ( is_array( $value ) ) {
            self::sort_keys( $value );
        }

        return md5( (string) wp_json_encode( $value ) );
    }

    /**
     * Sort keys at every level, so the same data hashes the same in any key order.
     *
     * @param array $value Value, sorted in place.
     * @return void
     */
    private static function sort_keys( array &$value ) {
        ksort( $value );
        foreach ( $value as &$item ) {
            if ( is_array( $item ) ) {
                self::sort_keys( $item );
            }
        }
    }

    /**
     * The token's signature.
     *
     * @param string $body Token body.
     * @return string
     */
    private static function sign( string $body ): string {
        return hash_hmac( 'sha256', $body, wp_salt( 'auth' ) . self::PREFIX );
    }
}
