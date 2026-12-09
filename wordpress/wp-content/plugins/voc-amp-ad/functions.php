<?php


function vcampad_enqueue($hook) {


    wp_enqueue_style( 'vocentoampad_styles', plugins_url('/assets/css/style.css', __FILE__)  );

}

//enqueue
add_action('admin_enqueue_scripts', 'vcampad_enqueue');

add_action( 'admin_menu', function(){
    vcampad_compose_admin_menu_site();
});


function vcampad_compose_admin_menu_site(){

    add_menu_page( "Vocento AMP Ad Site", "Vocento AMP Ad Site", 'manage_options', "network_ampad_settings_site" );

    add_submenu_page ( 'network_ampad_settings_site','Ajustes', 'Ajustes', 'manage_options', 'network_ampad_settings_site', function(){
        $VCHASP=new VCAMPAdPageSite("Ajustes");
        $VCHASP->render_page();
    } );


}


?>