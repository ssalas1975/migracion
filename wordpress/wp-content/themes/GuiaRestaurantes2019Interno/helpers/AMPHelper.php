<?php

add_action( 'init', 'guiarestaurantes_amp_init');

function guiarestaurantes_amp_init() {

    if ( false === apply_filters( 'guiarestaurantes_amp_is_enabled', true ) ) {
        return;
    }

    define( 'guiarestaurantes_AMP_QUERY_VAR', apply_filters( 'guiarestaurantes_amp_query_var', 'amp' ) );

    do_action( 'guiarestaurantes_amp_init' );

    add_rewrite_endpoint( guiarestaurantes_AMP_QUERY_VAR, EP_ALL );
    add_post_type_support( 'post', guiarestaurantes_AMP_QUERY_VAR );
    add_post_type_support( 'page', guiarestaurantes_AMP_QUERY_VAR );

    add_filter( 'request', 'guiarestaurantes_amp_force_query_var_value' );

    //flush_rewrite_rules();
}

function guiarestaurantes_amp_force_query_var_value( $query_vars ) {


    if(strpos($_SERVER['REQUEST_URI'], '_amp') == false)
    {
        return $query_vars;
    }


    if(strpos($_SERVER['REQUEST_URI'], '/amp/') !== false)
    {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
        include( get_query_template( '404' ) );
        die();
    }



    if(strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false)
    {
        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
    }


    if ( isset( $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] ) && '' === $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] ) {
        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
    }



    //Miramos si es un tipo de cocina o rango de precio
    if($query_vars['localidad'])
    {
        $is_tipoCocina=get_term_by( 'slug', $query_vars['localidad'],'tipo-cocina');
        if($is_tipoCocina)
        {
             $query_vars['tipo-cocina']= $query_vars['localidad'];
             unset($query_vars[ 'localidad' ]);
        }

        $is_rangoPrecio=get_term_by( 'slug', $query_vars['localidad'],'rango-precio');
        if($is_rangoPrecio)
        {
            $query_vars['rango-precio']= $query_vars['localidad'];
            unset($query_vars[ 'localidad' ]);
        }
    }



    if ((substr($query_vars[ 'name' ], -strlen("_amp")) === "_amp") || (isset( $query_vars[ 'name' ] ) && 'index_amp' === $query_vars[ 'name' ])) {

        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;

        if('index_amp' == $query_vars[ 'name' ])
            {
                unset($query_vars[ 'name' ]);
            }
            else{

                $tem_name=$query_vars[ 'name' ];
                $query_vars['name']=str_replace("_amp","",$tem_name);
            }
    }



    if('index_amp' == $query_vars[ 'pagename' ])
    {
        unset($query_vars[ 'pagename' ]);
    }

    if (  $query_vars[ 'category_name' ]==='index_amp.html') {
        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
        unset($query_vars[ 'category_name' ]);
    }

    //Tag
    if ( strpos($query_vars[ 'category_name' ],"tag/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
        $query_vars[ 'tag' ]=str_replace("tag/","",$query_vars[ 'category_name' ]);
        unset($query_vars[ 'category_name' ]);
    }

    ////Tipo cocina
    //if ( strpos($query_vars[ 'pagename' ],"tipo-cocina/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
    //    $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
    //    $query_vars[ 'taxonomy' ]=str_replace("tipo-cocina/","",$query_vars[ 'pagename' ]);
    //    $query_vars[ 'taxonomy' ]=str_replace("index_amp.html","", $query_vars[ 'taxonomy' ]);
    //    unset($query_vars[ 'pagename' ]);
    //}

    ////Rango precio
    //if ( strpos($query_vars[ 'pagename' ],"rango-precio/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
    //    $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
    //    $query_vars[ 'taxonomy' ]=str_replace("rango-precio/","",$query_vars[ 'pagename' ]);
    //    $query_vars[ 'taxonomy' ]=str_replace("index_amp.html","", $query_vars[ 'taxonomy' ]);
    //    unset($query_vars[ 'pagename' ]);
    //}


    //Author
    if ( strpos($query_vars[ 'category_name' ],"autor/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
        $query_vars[ guiarestaurantes_AMP_QUERY_VAR ] = 1;
        $query_vars[ 'author_name' ]=str_replace("autor/","",$query_vars[ 'category_name' ]);
        unset($query_vars[ 'category_name' ]);
    }

    do_action( 'guiarestaurantes_amp_set' );

    return $query_vars;
}

function guiarestaurantes_content_filter_amp_image($content){

    // $re = '/<(p|a)(.+)img(.[^>]+)>(<(.[^>]+)>)?/m';
    $re = '/<img (.[^>]+)>/m';
    preg_match_all($re, $content, $matches);


    foreach($matches as $match)
    {
        foreach($match as $match_image)
        {

            $re = '/class="(.[^\"]+)"/m';
            preg_match_all($re, $match_image, $matches_class);


            $figure_class="";

            switch($matches_class[1][0]){
                case 'alignnone':$figure_class="class='imagen completa'"; break;
                case 'alignright':$figure_class="class='imagen derecha'";break;
                case 'alignleft':$figure_class="class='izquierda'";break;
                case 'aligncenter':$figure_class="class='imagen completa'";break;
                default:$figure_class="class='imagen completa'"; break;
            }


            $re = '/src=\"(.[^\"]+)\"/m';
            preg_match_all($re, $match_image, $matches_src);

            if(count($matches_src) && $matches_src[1])
            {
                $img_src=$matches_src[1][0];
                $html='';
                $html.='<figure '.$figure_class.'>';
                $html.=' <amp-img src="'.$img_src.'" layout="responsive" width="16" height="9"></amp-img>';
                $html.='<figcaption class="pie-foto"></figcaption>';
                $html.='</figure>';

                $content=str_replace($match_image,$html,$content);
            }



        }
    }

    return $content;
}

function guiarestaurantes_content_filter_amp_styles($content){

    $re = '/style=\"(.[^\"]+)\"/m';
    $replace='';
    return preg_replace($re, $replace, $content);

}



function guiarestaurantes_content_filter_amp_generic($content){

    if(!guiarestaurantes_is_amp_endpoint())
    {
        return $content;
    }

    $replace='';
    $re = '/<object(.(?!object))+<\/object>/msi';
    $content = preg_replace($re, $replace, $content);

    $replace='';
    $re = '/<script(.*?)>(.*?)<\/script>/msi';
    $content = preg_replace($re, $replace, $content);

    $re = '/<style(.(?!style))+<\/style>/msi';
    $content = preg_replace($re, $replace, $content);

    $re = '/(<(font|FONT)(.[^>]+)>|<\/(FONT|font)>)/msi';
    $content = preg_replace($re, $replace, $content);

    $re = '/<(img|IMG)(.[^>]+)(src=((\"|\')(.[^\"\']+)(\"|\')))(.[^>]+)/msi';
    $content = preg_replace($re, "<amp-img  layout='fill' width='16' height='9' $3", $content);

    $re = '/<(img|IMG)/m';
    $content = preg_replace($re, "<amp-img width='16' height='9'", $content);

    $content=guiarestaurantes_amp_replace_iframe($content);

    return $content;

}

function guiarestaurantes_content_filter_amp_scripts($content){

    $re = '/<script(.*?)>(.*?)<\/script>/msi';
    $replace='';
    return preg_replace($re, $replace, $content);

}

function guiarestaurantes_amp_replace_iframe($content){

    if(guiarestaurantes_is_amp_endpoint())
    {
        $content=guiarestaurantes_amp_replace_iframe_youtube($content);
        $content=guiarestaurantes_amp_replace_generic_iframe($content);
    }

    return $content;
}

function guiarestaurantes_amp_replace_iframe_youtube($content){

    return $content;

    $re = '/<(iframe|IFRAME)(.[^>]+)youtube(.[^>]+)embed\/([a-zA-Z0-9_]+)(.[^>]+)><\/(iframe|IFRAME)>/msi';
    $replace='<amp-youtube data-videoid="$3" layout="responsive" width="560" height="315"></amp-youtube>';
    return preg_replace($re, $replace, $content);

}

function guiarestaurantes_amp_replace_generic_iframe($content)
{
    $re = '/<iframe(.[^>]*)?src=\"(.[^\"]+)\"(.[^>]+)><\/iframe>/msi';
    preg_match_all($re, $content, $matches_src);

    $replace='<amp-iframe width=560 height=315
                   layout="responsive"
                   sandbox="allow-scripts allow-same-origin"
                   src="$2">
                 <amp-img layout="fill" src="http://www.abc.es/2015/img/abc.png" placeholder></amp-img>
                </amp-iframe>';


    $content= preg_replace($re, $replace, $content);

    foreach($matches_src[2] as $matchIframe){

        $content=str_replace($matchIframe,str_replace("http://","https://",$matchIframe),$content);
    }


    return $content;



}