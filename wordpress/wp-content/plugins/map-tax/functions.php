<?php
/*
Plugin Name: Mapeo taxonomias
Description: Mapeo taxonomias
Version:     1.0
Author:      Meytel
Author URI:
Text Domain: map-tax
 */


add_action( 'admin_menu', function(){
    map_tax_compose_menu();
});

function map_tax_compose_menu(){
    add_menu_page( "Map:Tax", "Map:Tax", 'manage_options', "vocento-map-tax", function(){
        map_tax();
    } );
}

function map_tax(){
    map_precio();
    echo "mapped precio";
    map_tipo_cocina();
    echo "mapped tipo cocina";
    map_provincia();
    echo "mapped provincia";
     map_tipo_localidad();
     echo "mapped localidad";


}

function map_precio(){


    foreach(get_posts(array('numberposts'=>-1)) as $post)
    {
        $precio=get_post_meta($post->ID,'precio',true);
        $re = '/([\.,0-9]+)/m';
        preg_match_all($re, $precio, $matches);
        if($matches && $matches[0])
        {
            $precio=$matches[0][0];
            update_post_meta($post->ID,'precio',$precio);
        }
    }
}

function map_tipo_localidad(){

      $re = '/\((.+)\)/m';

    foreach(get_posts(array('numberposts'=>-1)) as $post)
    {


             $localidad=get_post_meta($post->ID,'ciudad',true);

             if(!$localidad)
                 continue;


             preg_match_all($re, $localidad, $matches);
             $provincia=$matches[1][0];


            $localidad=preg_replace($re,"",$localidad);

            $tipo_id=term_exists($localidad, 'localidad');

            if(!is_wp_error($tipo_id))
            {
                $tipo_id=$tipo_id['term_id'];
            }

            if(!$tipo_id)
            {
                $tipo=wp_insert_term( $localidad, 'localidad');

                if(!is_wp_error($tipo))
                {
                    $tipo_id=$tipo['term_id'];
                }
                else
                {
                    $tipo_id= $tipo->error_data['term_exists'];
                }
            }

            if($tipo_id)
            {
                wp_set_post_terms( $post->ID, $tipo_id, 'localidad',false);
                update_post_meta($post->ID,'localidad',$tipo_id);
            }




            //Ahora si tiene provincia en el nombre...
            if($provincia)
            {
               $pid = map_create_provincia($provincia);
               wp_set_post_terms( $post->ID, $pid, 'provincia',false);
               update_term_meta($tipo_id, 'provincia', $pid);
            }
            else{
                wp_set_post_terms( $post->ID, get_post_meta($post->ID,'provincia',true), 'provincia',false);
                update_term_meta($tipo_id, 'provincia', get_post_meta($post->ID,'provincia',true));
            }

    }
}

function map_tipo_cocina(){
    foreach(get_posts(array('numberposts'=>-1)) as $post)
    {
        foreach(wp_get_post_tags($post->ID) as $tipo_cocina){
            $tipo_id=term_exists($tipo_cocina->slug, 'tipo-cocina');

            if(!$tipo_id)
            {
                $tipo=wp_insert_term( $tipo_cocina->name, 'tipo-cocina');

                if(!is_wp_error($tipo))
                {
                    $tipo_id=$tipo['term_id'];
                }
                else
                {
                    $tipo_id= $tipo->error_data['term_exists'];
                }
            }

            if($tipo_id)
            {
                wp_set_post_terms( $post->ID, $tipo_id, 'tipo-cocina',true);
            }
        }
    }
}

function map_provincia(){

    foreach(get_posts(array('numberposts'=>-1)) as $post)
    {
        foreach(wp_get_post_categories($post->ID) as $tipo_cocina_id){
            $tipo_cocina=get_category($tipo_cocina_id);
            $tipo_id=term_exists($tipo_cocina->slug, 'provincia');

            if(!is_wp_error($tipo_id))
            {
                $tipo_id=$tipo_id['term_id'];
            }

            if(!$tipo_id)
            {
                $tipo=wp_insert_term( $tipo_cocina->name, 'provincia');

                if(!is_wp_error($tipo))
                {
                    $tipo_id=$tipo['term_id'];
                }
                else
                {
                    $tipo_id= $tipo->error_data['term_exists'];
                }
            }

            if($tipo_id)
            {
                wp_set_post_terms( $post->ID, $tipo_id, 'provincia',false);
                update_post_meta($post->ID,'provincia',$tipo_id);
            }
        }
    }
}

function map_create_provincia($provincia_name){

    $tipo=wp_insert_term( $provincia_name, 'provincia');

    if(!is_wp_error($tipo))
    {
        $pid=$tipo['term_id'];
    }
    else
    {
        $pid= $tipo->error_data['term_exists'];
    }

    if($pid)
        return $pid;

    return false;
}

?>