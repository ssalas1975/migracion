<?php
/**
 * WordPress booster V 3.1 by tagDiv
 */

do_action('td_wp_booster_before');


// theme utility files
require_once('td_global.php');
require_once('td_options.php');

require_once('td_util.php');

// load the wp_booster_api
require_once('td_api.php');

require_once('wp-admin/panel/panel_core/td_panel_data_source.php');

do_action('td_global_after');

require_once('td_global_blocks.php');
locate_template('includes/wp_booster/td_menu.php', true);
td_api_autoload::add('td_nav_menu_edit_walker', td_global::$get_template_directory . '/includes/wp_booster/td_menu_back.php');

require_once('td_social_icons.php');
require_once('td_js_buffer.php');
require_once('td_unique_posts.php');
require_once('td_module.php');
require_once('td_block.php');
require_once('td_cake.php');
require_once('td_first_install.php');
require_once("td_fonts.php");
require_once('td_translate.php'); // Necesario para __td() en td_js_generator.php
require_once('td_js_generator.php');
require_once('td_block_widget.php');
require_once('td_background.php');
require_once('td_background_render.php');

require_once('td_autoload_classes.php');
td_api_autoload::add('td_log', td_global::$get_template_directory . '/includes/wp_booster/td_log.php');
td_api_autoload::add('td_css_inline', td_global::$get_template_directory . '/includes/wp_booster/td_css_inline.php');
td_api_autoload::add('td_login', td_global::$get_template_directory . '/includes/wp_booster/td_login.php');
td_api_autoload::add('td_category_template', td_global::$get_template_directory . '/includes/wp_booster/td_category_template.php');
td_api_autoload::add('td_category_top_posts_style', td_global::$get_template_directory . '/includes/wp_booster/td_category_top_posts_style.php');
td_api_autoload::add('td_page_generator', td_global::$get_template_directory . '/includes/wp_booster/td_page_generator.php');
td_api_autoload::add('td_block_layout', td_global::$get_template_directory . '/includes/wp_booster/td_block_layout.php');
td_api_autoload::add('td_template_layout', td_global::$get_template_directory . '/includes/wp_booster/td_template_layout.php');
td_api_autoload::add('td_css_compiler', td_global::$get_template_directory . '/includes/wp_booster/td_css_compiler.php');
td_api_autoload::add('td_module_single_base', td_global::$get_template_directory . '/includes/wp_booster/td_module_single_base.php');
td_api_autoload::add('td_smart_list', td_global::$get_template_directory . '/includes/wp_booster/td_smart_list.php');
td_api_autoload::add('td_remote_cache', td_global::$get_template_directory . '/includes/wp_booster/td_remote_cache.php');
td_api_autoload::add('td_remote_http', td_global::$get_template_directory . '/includes/wp_booster/td_remote_http.php');
td_api_autoload::add('td_weather', td_global::$get_template_directory . '/includes/wp_booster/td_weather.php');
td_api_autoload::add('td_exchange', td_global::$get_template_directory . '/includes/wp_booster/td_exchange.php');
td_api_autoload::add('td_instagram', td_global::$get_template_directory . '/includes/wp_booster/td_instagram.php');
td_api_autoload::add('td_pinterest', td_global::$get_template_directory . '/includes/wp_booster/td_pinterest.php');
td_api_autoload::add('td_remote_video', td_global::$get_template_directory . '/includes/wp_booster/td_remote_video.php');
td_api_autoload::add('td_css_buffer', td_global::$get_template_directory . '/includes/wp_booster/td_css_buffer.php');
td_api_autoload::add('td_data_source', td_global::$get_template_directory . '/includes/wp_booster/td_data_source.php');
td_api_autoload::add('td_help_pointers', td_global::$get_template_directory . '/includes/wp_booster/td_help_pointers.php');
td_api_autoload::add('td_block_template', td_global::$get_template_directory . '/includes/wp_booster/td_block_template.php');

/* ----------------------------------------------------------------------------
 * video thumbnail & featured video embeds support
 */
td_api_autoload::add('td_video_support', td_global::$get_template_directory . '/includes/wp_booster/td_video_support.php');
add_action('save_post', array('td_video_support', 'on_save_post_get_video_thumb'), 12 );
add_action('admin_notices', array('td_video_support', 'td_twitter_on_admin_notices') );
add_action('admin_notices', array('td_video_support', 'td_twitter_class_on_admin_notices') );


/* ----------------------------------------------------------------------------
 * more articles box
 */
td_api_autoload::add('td_more_article_box', td_global::$get_template_directory . '/includes/wp_booster/td_more_article_box.php');
add_action('wp_footer', array('td_more_article_box', 'on_wp_footer_render_box'));


/* ----------------------------------------------------------------------------
 * td_admin_popup
 */
td_api_autoload::add('td_admin_popup', td_global::$get_template_directory . '/includes/wp_booster/td_admin_popup.php');
td_api_autoload::add('td_admin_tips', td_global::$get_template_directory . '/includes/wp_booster/td_admin_tips.php');


/* ----------------------------------------------------------------------------
 * td_global_blocks
 */
td_api_autoload::add('td_global_blocks', td_global::$get_template_directory . '/includes/wp_booster/td_global_blocks.php');


/* ----------------------------------------------------------------------------
 * td_util
 */
td_api_autoload::add('td_util', td_global::$get_template_directory . '/includes/wp_booster/td_util.php');


/* ----------------------------------------------------------------------------
 * td_social_icons
 */
td_api_autoload::add('td_social_icons', td_global::$get_template_directory . '/includes/wp_booster/td_social_icons.php');


/* ----------------------------------------------------------------------------
 * td_module
 */
td_api_autoload::add('td_module', td_global::$get_template_directory . '/includes/wp_booster/td_module.php');


/* ----------------------------------------------------------------------------
 * td_block
 */
td_api_autoload::add('td_block', td_global::$get_template_directory . '/includes/wp_booster/td_block.php');


/* ----------------------------------------------------------------------------
 * td_cake
 */
td_api_autoload::add('td_cake', td_global::$get_template_directory . '/includes/wp_booster/td_cake.php');


/* ----------------------------------------------------------------------------
 * td_first_install
 */
td_api_autoload::add('td_first_install', td_global::$get_template_directory . '/includes/wp_booster/td_first_install.php');


/* ----------------------------------------------------------------------------
 * td_fonts
 */
td_api_autoload::add('td_fonts', td_global::$get_template_directory . '/includes/wp_booster/td_fonts.php');


/* ----------------------------------------------------------------------------
 * td_js_generator
 */
td_api_autoload::add('td_js_generator', td_global::$get_template_directory . '/includes/wp_booster/td_js_generator.php');


/* ----------------------------------------------------------------------------
 * td_block_widget
 */
td_api_autoload::add('td_block_widget', td_global::$get_template_directory . '/includes/wp_booster/td_block_widget.php');


/* ----------------------------------------------------------------------------
 * td_background
 */
td_api_autoload::add('td_background', td_global::$get_template_directory . '/includes/wp_booster/td_background.php');


/* ----------------------------------------------------------------------------
 * td_background_render
 */
td_api_autoload::add('td_background_render', td_global::$get_template_directory . '/includes/wp_booster/td_background_render.php');
