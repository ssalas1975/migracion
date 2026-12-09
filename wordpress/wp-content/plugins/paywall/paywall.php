<?php

/**
 * @package Vocento Paywall
 */
/*
Plugin Name: Vocento Paywall
Plugin URI:
Description: Vocento Paywall
Version: 1.0
Author: Meytel
Author URI: https://www.meytel.net/
License: Vocento
Text Domain: vocento-paywall
 */


define('VOCENTO_PAYWALL_PLUGIN_NAME', 'paywall');
define('VOCENTO_PAYWALL_VERSION', '1.0');
define('VOCENTO_PAYWALL__THEME_FOLDER', 'paywall');
define('VOCENTO_PAYWALL__PLUGIN_DIR', plugin_dir_path(__FILE__));
define('VOCENTO_PAYWALL__PLUGIN_URL', plugin_dir_url(__FILE__));
define('VOCENTO_PAYWALL__THEME_OVERWRITE_PATH', get_template_directory() . "/" . VOCENTO_PAYWALL__THEME_FOLDER . "/");
define('VOCENTO_DOMAIN', 'vocento-paywall');

require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.paywall.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.paywall-vars.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.paywall-esi.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.paywall-templater.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.paywall-request-handler.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/interface.options.manager.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'class/class.options.manager.factory.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'utils/paywall.utils.php');



/*FRONT*/
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'front/class/options/front.class.options.manager.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'public/functions.php');


/*ADMIN */
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/enums/enum.paywall.listtype.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/interface.options.storage.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/interfaces/interface.iadminpage.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.factory.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.abstract.storage.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.storage.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.manager.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.pageloader.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.menu.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.page.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.abstract.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.settings.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.posttype.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.archive.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.help.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.lists.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.template.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/pages/class.paywall.admin.page.help.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/metaboxes/class.paywall.admin.metabox.php');


/**NETWORK **/
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.network.storage.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/options/class.options.network.manager.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.network.page.php');
require_once(VOCENTO_PAYWALL__PLUGIN_DIR . 'admin/class/class.paywall.admin.network.menu.php');




/**
 * Considerar meter estos hooks en cada .php
 */
add_action('init', array('PayWall', 'init'));
add_action('init', array('PayWallTemplater', 'init'));
add_action('init', array('PayWallRequestHandler', 'init'));
add_action('init', array('PayWallAdmin', 'init'));
add_action('init', array('PayWallAdminMenu', 'init'));
add_action('init', array('PayWallAdminNetworkMenu', 'init'));
add_action('init', array('PayWallAdminPage', 'init'));
add_action('init', array('PayWallAdminNetworkPage', 'init'));
add_action('init', array('PayWallAdminMetaboxSettings', 'init'));



/**
 * Resetear la configuración: get_option('paywalloptions')
 */
function pluginprefix_deactivate()
{
    $paywallOptionsConfig = get_option('paywalloptions');
    $paywallOptionsConfig["closeBlogUsertype"] = null;
    $paywallOptionsConfig = array_filter($paywallOptionsConfig);
    update_option('paywalloptions', $paywallOptionsConfig);
}
register_deactivation_hook(__FILE__, 'pluginprefix_deactivate');
