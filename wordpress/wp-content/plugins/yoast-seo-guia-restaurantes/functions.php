<?php
/*
Plugin Name: Guía Restaurantes: Fix para YoastS EO
Description: Guía Restaurantes: Fix para YoastS EO
Version:     1.0
Author:      Meytel
Author URI:
Text Domain: guia-yoast-seo-fix
 */

add_filter('home_url', 'GR_replace_domain_yoast_plugin',1);
add_filter('wp_get_attachment_url', 'GR_replace_domain_yoast_plugin',1);
add_filter('wp_get_attachment_thumb_url', 'GR_replace_domain_yoast_plugin',1);
add_filter( 'wpseo_xml_sitemap_img_src', 'GR_replace_domain_yoast_plugin' );



function GR_replace_domain_yoast_plugin($content)
{

    if(strpos($_SERVER['REQUEST_URI'],".xml") >=0)
    {

        $DOMAIN="pre-www.abc.es";

        if (($_ENV["ENVIRON"] == "PRO"))
        {
            $DOMAIN="www.abc.es";
        }

        $final_url= preg_replace('/:\/\/(.[^\/]+)\/?(guia-restaurantes\/)?/m','://'.$DOMAIN.'/guia-restaurantes/',$content);
        $final_url= str_replace("//wp","/wp",$final_url);
        return $final_url;
    }
    $content= str_replace("//wp","/wp",$content);
    return $content;


}


