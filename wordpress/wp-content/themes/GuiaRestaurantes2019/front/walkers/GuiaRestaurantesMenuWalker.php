<?php

/**
 * MenuWalker short summary.
 *
 * MenuWalker description.
 *
 * @version 1.0
 * @author j.godoy
 */
class GuiaRestaurantesMenuWalker extends Walker {

    // Tell Walker where to inherit it's parent and id values
    var $db_fields = array(
        'parent' => 'menu_item_parent',
        'id'     => 'db_id'
    );


    public function start_lvl( &$output, $depth = 0, $args = array() ) {


    }

    public function end_lvl( &$output, $depth = 0, $args = array() ) {


    }


    public function end_el( &$output, $item, $depth = 0, $args = array() ) {


    }


    function clean_domain($url){
        return preg_replace('/(http(s)?:)?\/\/(.[^\/]+)\/(guia-restaurantes)?\/?/m','',$url);
    }

    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {

        $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";



        $actual_link=$this->clean_domain($actual_link);

        $current_url=explode('?', $actual_link)[0];

        $taxnomy = get_queried_object();

        $output .= sprintf( "\n<li %s><a href='%s'>%s</a></li>\n",
                ((($current_url=="" || $current_url=="/") && ($this->clean_domain($item->url)=="" || $this->clean_domain($item->url)=="/" ||  $this->clean_domain($item->url)=="/guia-restaurantes/")) || ($current_url==$this->clean_domain($item->url) || ($current_url !="/" && $this->clean_domain($item->url) !="/" && strpos($current_url,$this->clean_domain($item->url))!==false )) ?' class="activo"' : ''),
                $item->url,
                ucfirst($item->title)
            );



    }

}