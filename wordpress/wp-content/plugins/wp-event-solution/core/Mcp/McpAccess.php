<?php
/**
 * Who may use AI apps
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use Eventin\Mcp\Oauth\OauthServer;

defined( 'ABSPATH' ) || exit;

/**
 * Who may connect an AI app. Each tool also checks its own dashboard rule.
 */
class McpAccess {

    /**
     * An event manager holds this, from the Manage Access screen (core/AccessControl/Permission.php).
     * The routes then keep them to their own events through Ownership.
     */
    const MANAGER_CAP = 'etn_manage_event';

    /**
     * Whether a user is a site admin.
     *
     * @param int $user User id.
     * @return bool
     */
    public static function is_admin( int $user ): bool {
        return $user > 0 && user_can( $user, 'manage_options' );
    }

    /**
     * Whether a user may connect an AI app and run tools at all.
     *
     * @param int|null $user User id, the current user by default.
     * @return bool
     */
    public static function can_use_tools( $user = null ): bool {
        $user = (int) ( $user ?? get_current_user_id() );

        return self::is_admin( $user ) || ( $user > 0 && user_can( $user, self::MANAGER_CAP ) );
    }

    /**
     * Whether a user may run tools that change something on this request.
     *
     * @param int $user User id.
     * @return bool
     */
    public static function can_change( int $user ): bool {
        return self::can_use_tools( $user ) && OauthServer::can_change();
    }
}
