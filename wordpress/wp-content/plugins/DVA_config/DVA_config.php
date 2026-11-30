<?php
/*
Plugin Name: DVA config
Description: Añade en el head y body del frontal los códigos que se configuren, por ejemplo para analítica, cookies, GDPR,....
Version:     1.0
Author:      Emilio Rodríguez
*/

if ( ! defined( 'ABSPATH' ) ) {
	die( 'Access denied.' );
}

class DVA_config {

	public static $data;
	
	public static function init() {
		//opciones del plugin
		self::$data = get_option('DVA_config_data');
		
		//valores iniciales por defecto. Se pueden cambiar desde el backend
		if (!is_array(self::$data) || !isset(self::$data['head']) || !isset(self::$data['body']) ) {
			add_option('DVA_config_data');	
			update_option('DVA_config_data', array( 
													'head'=>'',
													'body'=>'',														
												));
		}
	}
	
	/**
	 * añadimos la parte del código del frontal al head
	 *
	 * @return void
	 */
	public static function add_frontal_head(){
		echo(self::$data['head']);
	}

	/**
	 * añadimos la parte del código del frontal al body
	 *
	 * @return void
	 */
	public static function add_frontal_body(){
		//cambiamos el literal {window.location.href} por la página actual para la llamada noscript de vocento analytics B
		echo(mb_ereg_replace ('{window.location.href}' , urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ,self::$data['body']));
	}
	


}
//inicializamos el plugin
add_action('init', array( 'DVA_config', 'init' ));

//añadimos el head al frontal
add_action('wp_head',array( 'DVA_config', 'add_frontal_head' ));

//añadimos el body al frontal
add_action( 'wp_footer', array( 'DVA_config', 'add_frontal_body') );



//Include admin file if needed
if(is_admin()){
	include_once('DVA_config_admin.php');
}

