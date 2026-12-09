<?php

class PayWallAdminNetworkMenu
{
    private static $initiated = false;

    public static function init()
    {
        if (!self::$initiated) {
            self::init_hooks();
        }
    }

    /**
     * Initializes WordPress hooks
     */
    private static function init_hooks()
    {
        self::$initiated = true;

        add_action('network_admin_menu', array('PayWallAdminNetworkMenu', 'admin_menu'), 5);
    }

    /**
     * Handle the admin_menu hook
     */
    public static function admin_menu()
    {
        self::load_menu();
    }

    /**
     * Add menus to admin
     */
    public static function load_menu()
    {
        if (PayWallUtils::paywall_is_plugin_active_for_network()) {
            add_menu_page(__('Vocento:Evolock for WP', VOCENTO_DOMAIN), __('Vocento:Evolock for WP', VOCENTO_DOMAIN), 'create_users', 'vocento-evolock-wp-settings', array('PayWallAdminNetworkPage', 'display'));
            add_submenu_page('vocento-evolock-wp-settings', __('Post types', VOCENTO_DOMAIN), __('Post types', VOCENTO_DOMAIN), 'create_users', 'vocento-evolock-wp-post-types', array('PayWallAdminPage', 'display'));
            add_submenu_page('vocento-evolock-wp-settings', __('Lists', VOCENTO_DOMAIN), __('Lists', VOCENTO_DOMAIN), 'create_users', 'vocento-evolock-wp-lists', array('PayWallAdminPage', 'display'));
            add_submenu_page('vocento-evolock-wp-settings', __('Template', VOCENTO_DOMAIN), __('Templates', VOCENTO_DOMAIN), 'create_users', 'vocento-evolock-wp-template', array('PayWallAdminPage', 'display'));
            add_submenu_page('vocento-evolock-wp-settings', __('Help', VOCENTO_DOMAIN), __('Help', VOCENTO_DOMAIN), 'create_users', 'vocento-evolock-wp-help', array('PayWallAdminPage', 'display'));
        }
    }
}
