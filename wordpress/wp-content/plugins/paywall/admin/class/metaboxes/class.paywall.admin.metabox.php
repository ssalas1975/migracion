<?php

class PayWallAdminMetaboxSettings
{
    private static $initiated = false;
    public static $PREMIUM_META_KEY="paywall_post_override";
    public static $FORCE_META_KEY="paywall_post_force";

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

        add_action('save_post', array('PayWallAdminMetaboxSettings', 'save_post'), 5);
        $user = wp_get_current_user();
        $allowed_roles = array('administrator');
        if (array_intersect($allowed_roles, $user->roles) || is_super_admin(get_current_user_id())) {
            add_action('add_meta_boxes', array('PayWallAdminMetaboxSettings', 'add_custom_meta_box'), 5);
        }
    }

    public static function save_post($post_id)
    {
        if (!isset($_POST["meta-box-nonce"]) || !wp_verify_nonce($_POST["meta-box-nonce"], basename(__FILE__))) {
            return $post_id;
        }

        if (!current_user_can("edit_post", $post_id)) {
            return $post_id;
        }

        if (defined("DOING_AUTOSAVE") && DOING_AUTOSAVE) {
            return $post_id;
        }

        if (isset($_POST["paywall_post_override"])) {
            $meta_box_checkbox_disable = $_POST["paywall_post_override"];
        }

        if (isset($_POST["paywall_post_force"])) {
            $paywall_post_force = $_POST["paywall_post_force"];
        }

        update_post_meta($post_id, PayWallAdminMetaboxSettings::$PREMIUM_META_KEY, $meta_box_checkbox_disable);
        update_post_meta($post_id, PayWallAdminMetaboxSettings::$FORCE_META_KEY, $paywall_post_force);

        if (isset($_POST["extra"])) {
            $meta_box_checkbox_extra = $_POST["extra"];
        }
        update_post_meta($post_id, "extra", $meta_box_checkbox_extra);

        if (isset($_POST["registerUser"])) {
            $meta_box_checkbox_registerUser = $_POST["registerUser"];
        }
        update_post_meta($post_id, "registerUser", $meta_box_checkbox_registerUser);
    }

    public static function add_custom_meta_box()
    {
        add_meta_box(
            'paywall-metabox',
            'Ajustes de PayWall',
            array('PayWallAdminMetaboxSettings', 'custom_meta_box_markup'),
            get_post_types(),
            'side',
            'high'
        );
    }

    public static function custom_meta_box_markup($object)
    {
        wp_nonce_field(basename(__FILE__), 'meta-box-nonce');
        include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/metaboxes/view-metabox.php");
    }
}
