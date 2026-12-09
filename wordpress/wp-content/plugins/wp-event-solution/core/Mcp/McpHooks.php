<?php
/**
 * AI apps hooks
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use Eventin\Mcp\Oauth\OauthServer;
use Eventin\Mcp\Oauth\OauthTokens;

defined( 'ABSPATH' ) || exit;

/**
 * Starts AI apps when they are turned on. Off means neither tools nor sign-in exist.
 */
class McpHooks {

    const OPTION = 'etn_mcp_enabled';

    /**
     * Whether an admin turned AI apps on.
     *
     * @return bool
     */
    public static function is_on(): bool {
        return (bool) get_option( self::OPTION, false );
    }

    /**
     * Register hooks. Runs on plugins_loaded: WordPress finds the current user before
     * init, and the token check must be in place by then.
     *
     * @return void
     */
    public static function register() {
        // The MCP page turns AI apps on, so its routes exist while they are off.
        McpSetup::register();
        add_action( 'update_option_' . self::OPTION, array( self::class, 'end_all_when_off' ), 10, 2 );
        add_action( 'delete_option_' . self::OPTION, array( OauthTokens::class, 'revoke_all' ) );

        if ( ! self::is_on() || ! function_exists( 'wp_register_ability' ) ) {
            return;
        }

        add_action( 'wp_abilities_api_categories_init', array( Abilities::class, 'register_category' ) );
        add_action( 'wp_abilities_api_init', array( Abilities::class, 'register_abilities' ) );
        add_action( 'mcp_adapter_init', array( McpServer::class, 'create' ) );
        OauthServer::register();
        add_action( OauthServer::CLEANUP_HOOK, array( Confirmation::class, 'cleanup' ), 30 );
    }

    /**
     * Turning AI apps off ends every connection at once.
     *
     * @param mixed $old   Old value.
     * @param mixed $value New value.
     * @return void
     */
    public static function end_all_when_off( $old, $value ) {
        if ( ! $value ) {
            OauthTokens::revoke_all();
            Confirmation::forget_all();
            wp_clear_scheduled_hook( OauthServer::CLEANUP_HOOK );
        }
    }
}
