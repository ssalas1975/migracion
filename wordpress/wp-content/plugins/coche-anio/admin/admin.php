<?php
require_once('pages/VCSC_Root_Menu_Page.php');
require_once('pages/VCSC_Settings_Menu_Page.php');
require_once('pages/VCSC_Sync_Menu_Page.php');

require_once('helper.php');

function vcsc_admin_style()
{
    wp_enqueue_style('vcsc-admin-styles', plugins_url('../css/admin-style.css', __FILE__));
}

add_action('admin_enqueue_scripts', 'vcsc_admin_style');


function mi_script_votaciones_assets() {
    wp_enqueue_script('mi-script-votacion', get_template_directory_uri() . '/js/votacion.js', array('jquery'), '1.0', true);

    wp_localize_script('mi-script-votacion', 'VotacionVars', array(
        'ajax_url' => ABSPATH."wp-content/ajaxrewrite.php",
        'nonce'    => wp_create_nonce('votacion_nonce_action')
    ));
}
add_action('wp_enqueue_scripts', 'mi_script_votaciones_assets');
