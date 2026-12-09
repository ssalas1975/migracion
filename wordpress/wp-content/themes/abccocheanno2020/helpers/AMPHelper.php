<?php

add_action( 'after_setup_theme', 'mejorcoche_amp_init');

function mejorcoche_amp_init() {

    if ( false === apply_filters( 'mejorcoche_amp_is_enabled', true ) ) {
        return;
    }

    define( 'MEJORCOCHE_AMP_QUERY_VAR', apply_filters( 'mejorcoche_amp_query_var', 'amp' ) );

    do_action( 'mejorcoche_amp_init' );

    add_rewrite_endpoint( MEJORCOCHE_AMP_QUERY_VAR, EP_ALL );
    add_post_type_support( 'post', MEJORCOCHE_AMP_QUERY_VAR );
    add_post_type_support( 'page', MEJORCOCHE_AMP_QUERY_VAR );

    add_filter( 'request', 'mejorcoche_amp_force_query_var_value' );

    //flush_rewrite_rules();
}

function mejorcoche_amp_force_query_var_value( $query_vars ) {
    if(strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false)
    {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
    }


    if ( isset( $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] ) && '' === $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] ) {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
    }


    if ((substr($query_vars[ 'name' ], -strlen("_amp")) === "_amp") || (isset( $query_vars[ 'name' ] ) && 'index_amp' === $query_vars[ 'name' ])) {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;

        if(get_current_blog_id()==1){
            if($query_vars[ 'category_name' ])
            {
                $query_vars['pagename']=  $query_vars[ 'category_name' ];
                unset($query_vars[ 'category_name' ]);
                unset($query_vars[ 'name' ]);
            }
        }
        else{

            if('index_amp' === $query_vars[ 'name' ])
            {
                unset($query_vars[ 'name' ]);
            }
            else{

                $tem_name=$query_vars[ 'name' ];
                $query_vars['name']=str_replace("_amp","",$tem_name);
            }
        }
    }


    if (  $query_vars[ 'category_name' ]==='index_amp.html') {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
        unset($query_vars[ 'category_name' ]);
    }

    //Tag
    if ( strpos($query_vars[ 'category_name' ],"tag/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
        $query_vars[ 'tag' ]=str_replace("tag/","",$query_vars[ 'category_name' ]);
        unset($query_vars[ 'category_name' ]);
    }

    //Author
    if ( strpos($query_vars[ 'category_name' ],"autor/")!==false && strpos($_SERVER['REQUEST_URI'],"_amp.html")!==false) {
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
        $query_vars[ 'author_name' ]=str_replace("autor/","",$query_vars[ 'category_name' ]);
        unset($query_vars[ 'category_name' ]);
    }


    //pages
    if ( strpos($query_vars[ 'pagename' ],"index_amp")!==false){
        $query_vars[ MEJORCOCHE_AMP_QUERY_VAR ] = 1;
        $query_vars[ 'pagename' ]=str_replace("/index_amp.html","",$query_vars[ 'pagename' ]);

    }


    do_action( 'mejorcoche_amp_set' );

    return $query_vars;
}

function mejorcoche_content_filter_amp_image($content){

    if(!mejorcoche_is_amp_endpoint())
    {
        return $content;
    }

    // $re = '/<(p|a)(.+)img(.[^>]+)>(<(.[^>]+)>)?/m';
    $re = '/<(img|IMG) (.[^>]+)>/m';
    preg_match_all($re, $content, $matches);


    foreach($matches as $match)
    {
        foreach($match as $match_image)
        {

            $re = '/class="(.[^\"]+)"/m';
            preg_match_all($re, $match_image, $matches_class);

            $rew = '/width="(.[^\"]+)"/m';
            preg_match_all($rew, $match_image, $width_values);

            $reh = '/height="(.[^\"]+)"/m';
            preg_match_all($reh, $match_image, $height_values);


            //$figure_class="";

            //switch($matches_class[1][0]){
            //    case 'alignnone':$figure_class="class='imagen completa'"; break;
            //    case 'alignright':$figure_class="class='imagen derecha'";break;
            //    case 'alignleft':$figure_class="class='izquierda'";break;
            //    case 'aligncenter':$figure_class="class='imagen completa'";break;
            //    default:$figure_class="class='imagen completa'"; break;
            //}

            $figure_class="";

            $classes=$matches_class[1][0];
            $figure_class="class='imagen completa'";
            $width=$width_values[1][0];
            $height=$height_values[1][0];

            if(!$width || !$height)
            {
                $width=16;
                $height=9;
            }



            if(strpos($classes,"alignnone")!==false)
            {
                $figure_class="class='imagen completa'";
            }

            if(strpos($classes,"alignright")!==false)
            {
                $figure_class="class='imagen derecha'";

            }

            if(strpos($classes,"alignleft")!==false)
            {
                $figure_class="class='izquierda'";
            }

            if(strpos($classes,"aligncenter")!==false)
            {
                $figure_class="class='imagen completa'";
            }


            $re = '/src=\"(.[^\"]+)\"/m';
            preg_match_all($re, $match_image, $matches_src);

            if(count($matches_src) && $matches_src[1])
            {
                $img_src=$matches_src[1][0];
                $html='';
                $html.='<figure '.$figure_class.'>';
                $html.=' <amp-img src="'.$img_src.'" layout="responsive" width="'.$width.'" height="'.$height.'"></amp-img>';
                //$html.='<figcaption class="pie-foto"></figcaption>';
                $html.='</figure>';

                $content=str_replace($match_image,$html,$content);
            }



        }
    }


    return $content;
}

function mejorcoche_content_filter_amp_styles($content){

    $re = '/style=\"(.[^\"]+)\"/msi';
    $replace='';
    return preg_replace($re, $replace, $content);

}

function mejorcoche_content_filter_amp_generic($content){

    if(!mejorcoche_is_amp_endpoint())
    {
        return $content;
    }

	$content=strip_tags($content,"<a><p><br><b><ul><li><ol><span><img><amp-img><iframe><amp-iframe><strong><figcaption><figure>");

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

    $content=mejorcoche_amp_replace_iframe($content);

    $content=strip_tags($content,"<a><p><br><b><ul><li><ol><span><img><amp-img><iframe><amp-iframe><strong><figcaption><figure>");


    return $content;

}

function mejorcoche_content_filter_amp_scripts($content){

    $re = '/<script(.*?)>(.*?)<\/script>/msi';
    $replace='';
    return preg_replace($re, $replace, $content);

}

function mejorcoche_amp_replace_iframe($content){

    if(mejorcoche_is_amp_endpoint())
    {
        $content=mejorcoche_amp_replace_iframe_youtube($content);
        $content=mejorcoche_amp_replace_generic_iframe($content);
    }

    return $content;
}

function mejorcoche_amp_replace_iframe_youtube($content){

    return $content;

    $re = '/<(iframe|IFRAME)(.[^>]+)youtube(.[^>]+)embed\/([a-zA-Z0-9_]+)(.[^>]+)><\/(iframe|IFRAME)>/msi';
    $replace='<amp-youtube data-videoid="$3" layout="responsive" width="560" height="315"></amp-youtube>';
    return preg_replace($re, $replace, $content);

}

function mejorcoche_amp_replace_generic_iframe($content)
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