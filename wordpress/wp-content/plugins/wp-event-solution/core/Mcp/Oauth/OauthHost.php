<?php
/**
 * What the sign-in server needs to know about Eventin
 *
 * @package Eventin
 */

namespace Eventin\Mcp\Oauth;

use Eventin\Mcp\Abilities;
use Eventin\Mcp\McpAccess;

defined( 'ABSPATH' ) || exit;

/**
 * Every Eventin name the sign-in classes use. The rest of this folder names no plugin,
 * so it can become a shared package by replacing this one file.
 */
class OauthHost {

    const REST_NAMESPACE = 'eventin/v2';
    const SERVER_ID      = 'eventin';
    const PREFIX         = 'etn_mcp_';
    const ISSUER_PATH    = '/eventin';
    const READ           = 'events.read';
    const WRITE          = 'events.write';

    /**
     * The plugin name shown to people.
     *
     * @return string
     */
    public static function name(): string {
        return __( 'Eventin', 'wp-event-solution' );
    }

    /**
     * The MCP route, with a leading slash.
     *
     * @return string
     */
    public static function mcp_route(): string {
        return '/' . self::REST_NAMESPACE . '/mcp';
    }

    /**
     * Whether a user may connect an AI app.
     *
     * @param int $user User id.
     * @return bool
     */
    public static function can_connect( int $user ): bool {
        return McpAccess::can_use_tools( $user );
    }

    /**
     * Whether a user may see and end every connection, not only their own.
     *
     * @param int $user User id.
     * @return bool
     */
    public static function sees_all( int $user ): bool {
        return McpAccess::is_admin( $user );
    }

    /**
     * Tool names to hide from the current user's connection, as the adapter writes them.
     *
     * @param bool $can_change Whether the connection may make changes.
     * @return string[]
     */
    public static function hidden_tools( bool $can_change ): array {
        $hidden = array();

        foreach ( Abilities::tools() as $name => $tool ) {
            $refused = ( ! $can_change && empty( $tool['readonly'] ) ) || ! call_user_func( $tool['can'] );
            if ( $refused ) {
                $hidden[] = str_replace( '/', '-', $name );
            }
        }

        return $hidden;
    }

    /**
     * What every connection may see, for the Allow page.
     *
     * @return string
     */
    public static function reads_text(): string {
        return __( 'See events, tickets, attendees, bookings, speakers and schedules', 'wp-event-solution' );
    }

    /**
     * What "Make changes" allows the current user, or '' while there is nothing to change.
     *
     * @return string
     */
    public static function changes_text(): string {
        foreach ( Abilities::tools() as $tool ) {
            if ( empty( $tool['readonly'] ) && call_user_func( $tool['can'] ) ) {
                return __( 'Make the changes your Eventin role allows, such as events, tickets, attendees, speakers and schedules. The app shows each change first and waits for your OK.', 'wp-event-solution' );
            }
        }

        return '';
    }
}
