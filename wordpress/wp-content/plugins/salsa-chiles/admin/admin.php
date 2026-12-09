<?php
require_once('pages/VCSC_Root_Menu_Page.php');
require_once('pages/VCSC_Settings_Menu_Page.php');
require_once('pages/VCSC_Sync_Menu_Page.php');

function vcsc_admin_style()
{
    wp_enqueue_style('vcsc-admin-styles', plugins_url('../css/admin-style.css', __FILE__));
}

add_action('admin_enqueue_scripts', 'vcsc_admin_style');
