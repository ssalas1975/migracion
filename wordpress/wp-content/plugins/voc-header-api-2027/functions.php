<?php


function vcheaderapi_enqueue($hook) {


    wp_enqueue_style( 'vocentovcheaderapi_styles', plugins_url('/assets/css/style.css', __FILE__)  );

}

//enqueue
add_action('admin_enqueue_scripts', 'vcheaderapi_enqueue');

add_action( 'admin_menu', function(){
    vcheaderapi_compose_admin_menu_network();
});


function vcheaderapi_compose_admin_menu_network(){

    add_menu_page( "Vocento Header API", "Vocento Header API", 'manage_options', "network_vcheaderapi_settings" );

    add_submenu_page ( 'network_vcheaderapi_settings','Ajustes', 'Ajustes', 'manage_options', 'network_vcheaderapi_settings', function(){
        $VCHASP=new VCHeaderAPISettingsPage("Ajustes");
        $VCHASP->render_page();
    } );


}


?>