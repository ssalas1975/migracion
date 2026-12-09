<?php

class PayWall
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
        add_action('admin_enqueue_scripts', array('PayWall', 'handleStylesScripts'), 1, 0);
    }

    /**
     * Handle admin_enqueue_scripts
     */
    public static function handleStylesScripts()
    {
        wp_enqueue_style('paywall_admin_css', VOCENTO_PAYWALL__PLUGIN_URL . 'admin/assets/css/admin.css', false, '1.0.0');
        wp_enqueue_script('paywall_admin_js', VOCENTO_PAYWALL__PLUGIN_URL . 'admin/assets/js/paywallComun.js', false, '1.0.0');
    }
}
