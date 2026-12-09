<?php
// echo 'action '.$_POST['action'];
// echo 'portfolio_id '.$_POST['portfolio_id'];
// echo 'show_title '.$_POST['show_title'];

// echo ' peticioes tipo GET ';
// echo 'action GET ' . $_GET['action'];
// die('2222222');

// if (!isset( $_POST['action']) ||  !isset($_GET['action']))
//     die('-1');

//relative to where your plugin is located
require_once('../wp-load.php');

//Typical headers
header('Content-Type: text/html');
send_nosniff_header();

//Disable caching
header('Cache-Control: no-cache');
header('Pragma: no-cache');

$action = (isset($_POST['action'])) ? esc_attr($_POST['action']) : esc_attr($_GET['action']);

//A bit of security
$allowed_actions = array(
    'registrar_votacion',
    'comprobar_votacion_existente'
);


if (in_array($action, $allowed_actions)) {
    if (is_user_logged_in()) {
        do_action('wp_ajax_' . $action);
    } else {
        do_action('wp_ajax_nopriv_' . $action);
    }
} else {
    die('-2');
}
