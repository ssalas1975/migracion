<?php
/**
 * MCP page routes
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use Eventin\Mcp\Oauth\OauthHost;
use Eventin\Mcp\Oauth\OauthServer;

defined( 'ABSPATH' ) || exit;

/**
 * What the MCP page needs: whether AI apps are on, what is missing, and the URL.
 * Registered while AI apps are off, because the page is how an admin turns them on.
 */
class McpSetup {

    const ADAPTER_SLUG = 'mcp-adapter';
    const ADAPTER_FILE = 'mcp-adapter/mcp-adapter.php';
    const ADAPTER_HOST = 'downloads.wordpress.org';

    /**
     * Register the routes.
     *
     * @return void
     */
    public static function register() {
        add_action( 'rest_api_init', array( self::class, 'register_routes' ) );
    }

    /**
     * Admin-only routes for the page.
     *
     * @return void
     */
    public static function register_routes() {
        register_rest_route(
            OauthHost::REST_NAMESPACE,
            '/mcp/setup',
            array(
                array(
                    'methods'             => 'GET',
                    'callback'            => function () {
                        return self::reply( self::status() );
                    },
                    'permission_callback' => array( self::class, 'admin_only' ),
                ),
                array(
                    'methods'             => 'POST',
                    'callback'            => array( self::class, 'switch_mcp' ),
                    'permission_callback' => array( self::class, 'admin_only' ),
                ),
            )
        );

        register_rest_route(
            OauthHost::REST_NAMESPACE,
            '/mcp/setup/adapter',
            array(
                'methods'             => 'POST',
                'callback'            => array( self::class, 'add_adapter' ),
                'permission_callback' => array( self::class, 'admin_only' ),
            )
        );
    }

    /**
     * Admins only, from the dashboard (with its nonce).
     *
     * @param WP_REST_Request $request Request.
     * @return true|WP_Error
     */
    public static function admin_only( WP_REST_Request $request ) {
        if ( ! current_user_can( 'manage_options' ) ) {
            return new WP_Error( 'etn_mcp_forbidden', __( 'Only site admins can manage AI apps.', 'wp-event-solution' ), array( 'status' => rest_authorization_required_code() ) );
        }

        if ( ! wp_verify_nonce( (string) $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
            return new WP_Error( 'etn_mcp_invalid_nonce', __( 'Invalid nonce.', 'wp-event-solution' ), array( 'status' => 403 ) );
        }

        return true;
    }

    /**
     * What the page shows.
     *
     * @return array enabled, wordpress_ok, adapter (active, installed or missing), server
     *               (the adapter took the Eventin server), can_install, public_https, pro_active, mcp_url.
     */
    public static function status(): array {
        $active  = self::adapter_active();
        $enabled = McpHooks::is_on();
        $server  = McpServer::is_running();

        return array(
            'enabled'      => $enabled,
            'wordpress_ok' => function_exists( 'wp_register_ability' ),
            'adapter'      => $active ? 'active' : ( self::adapter_installed() ? 'installed' : 'missing' ),
            'server'       => $server,
            'can_install'  => current_user_can( 'install_plugins' ),
            'public_https' => self::is_public_https( home_url() ),
            'pro_active'   => class_exists( 'Wpeventin_Pro' ),
            'mcp_url'      => $enabled && $active && $server ? OauthServer::mcp_url() : '',
        );
    }

    /**
     * Turn AI apps on or off. Off ends every connection (McpHooks::end_all_when_off()).
     *
     * @param WP_REST_Request $request Body: enabled.
     * @return WP_REST_Response|WP_Error
     */
    public static function switch_mcp( WP_REST_Request $request ) {
        $body = json_decode( $request->get_body(), true );
        if ( ! is_array( $body ) || ! isset( $body['enabled'] ) || ! is_bool( $body['enabled'] ) ) {
            return new WP_Error( 'invalid_body', __( 'Send enabled as true or false.', 'wp-event-solution' ), array( 'status' => 400 ) );
        }

        $on = $body['enabled'];
        if ( $on && ! function_exists( 'wp_register_ability' ) ) {
            return new WP_Error( 'wordpress_too_old', __( 'AI apps need WordPress 6.9 or newer.', 'wp-event-solution' ), array( 'status' => 409 ) );
        }

        update_option( McpHooks::OPTION, $on ? 1 : 0 );

        // The server starts on the next request, so the page reads the status again after this.
        return self::reply(
            self::status(),
            $on ? __( 'AI apps can now connect.', 'wp-event-solution' ) : __( 'AI apps are turned off, and every connection has ended.', 'wp-event-solution' )
        );
    }

    /**
     * Install the MCP Adapter from wordpress.org if needed, and activate it.
     *
     * @return WP_REST_Response|WP_Error
     */
    public static function add_adapter() {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        if ( ! current_user_can( 'activate_plugins' ) ) {
            return new WP_Error( 'cannot_activate', __( 'Ask a site administrator to activate the MCP Adapter plugin.', 'wp-event-solution' ), array( 'status' => 403 ) );
        }

        if ( ! self::adapter_installed() ) {
            if ( ! current_user_can( 'install_plugins' ) ) {
                return new WP_Error( 'cannot_install', __( 'Ask a site administrator to install the MCP Adapter plugin.', 'wp-event-solution' ), array( 'status' => 403 ) );
            }

            require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/misc.php';
            require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

            $info = plugins_api( 'plugin_information', array( 'slug' => self::ADAPTER_SLUG ) );
            $link = is_wp_error( $info ) ? '' : (string) ( $info->download_link ?? '' );
            if ( 'https' !== wp_parse_url( $link, PHP_URL_SCHEME ) || self::ADAPTER_HOST !== wp_parse_url( $link, PHP_URL_HOST ) ) {
                return new WP_Error( 'adapter_not_found', __( 'The MCP Adapter could not be found on wordpress.org.', 'wp-event-solution' ), array( 'status' => 502 ) );
            }

            $installed = ( new \Plugin_Upgrader( new \Automatic_Upgrader_Skin() ) )->install( $link );
            if ( true !== $installed ) {
                return new WP_Error( 'adapter_not_installed', __( 'The MCP Adapter could not be installed.', 'wp-event-solution' ), array( 'status' => 502 ) );
            }
            wp_clean_plugins_cache();
        }

        $active = activate_plugin( self::ADAPTER_FILE );
        if ( is_wp_error( $active ) ) {
            return new WP_Error( $active->get_error_code(), $active->get_error_message(), array( 'status' => 500 ) );
        }

        // activate_plugin() can return null without activating, so read the plugin list.
        if ( ! is_plugin_active( self::ADAPTER_FILE ) ) {
            return new WP_Error( 'adapter_not_active', __( 'The MCP Adapter was installed but could not be activated. Activate it from the Plugins page.', 'wp-event-solution' ), array( 'status' => 500 ) );
        }

        // The adapter starts on the next request, so the page reloads the status then.
        return self::reply( array( 'adapter' => 'active' ) + self::status(), __( 'The MCP Adapter is active.', 'wp-event-solution' ) );
    }

    /**
     * Whether sign-in can work here: an https address the AI app's servers can reach.
     *
     * @param string $url Site address.
     * @return bool
     */
    public static function is_public_https( string $url ): bool {
        $parts = wp_parse_url( $url );
        $host  = strtolower( (string) ( $parts['host'] ?? '' ) );

        if ( 'https' !== ( $parts['scheme'] ?? '' ) || '' === $host || 'localhost' === $host || preg_match( '/\.(local|test|localhost|invalid|example)$/', $host ) ) {
            return false;
        }

        if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
            return (bool) filter_var( $host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
        }

        return true;
    }

    /**
     * The page's usual answer shape.
     *
     * @param array  $data    Status.
     * @param string $message Toast text, '' for none.
     * @return WP_REST_Response
     */
    private static function reply( array $data, string $message = '' ): WP_REST_Response {
        return new WP_REST_Response(
            array(
                'success' => 1,
                'message' => $message,
                'data'    => $data,
            )
        );
    }

    /**
     * Whether the MCP Adapter plugin itself is on. WooCommerce and others bundle an
     * older copy of the class, so the class alone does not prove it.
     *
     * @return bool
     */
    private static function adapter_active(): bool {
        if ( ! function_exists( 'is_plugin_active' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        return is_plugin_active( self::ADAPTER_FILE );
    }

    /**
     * Whether the adapter plugin is installed, active or not.
     *
     * @return bool
     */
    private static function adapter_installed(): bool {
        if ( ! function_exists( 'get_plugins' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        return array_key_exists( self::ADAPTER_FILE, get_plugins() );
    }
}
