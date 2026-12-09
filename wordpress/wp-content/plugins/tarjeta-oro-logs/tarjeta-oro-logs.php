<?php 
/*
Plugin Name: Tarjeta ORO logs: Visualiza los logs de tarjeta oro
Description: Visualiza los logs de tarjeta oro
Version:     1.0
Author:      J.Godoy
Author URI:  
Text Domain: abc-to-logs
*/

include_once ('functions.php');
include_once ('tarjeta-oro-logs-page.php');

 add_action( 'admin_menu', function(){
         vcabctolog_compose_menu();
});

function vcabctolog_compose_menu(){	
    add_menu_page( "Tarjeta ORO: Logs", "Tarjeta ORO: Logs", 'manage_options', "blog_tologs", function(){
       $logsTOPage=new TarjetaORO_Logs_Page();
       $logsTOPage->render_page();
   } );
}


?>