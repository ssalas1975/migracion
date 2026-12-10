<?php
/*  ----------------------------------------------------------------------------
    Newspaper V6.3+ Child theme - Please do not use this child theme with older versions of Newspaper Theme

    What can be overwritten via the child theme:
     - everything from /parts folder
     - all the loops (loop.php loop-single-1.php) etc
     - please read the child theme documentation: http://forum.tagdiv.com/the-child-theme-support-tutorial/


     - the rest of the theme has to be modified via the theme api:
       http://forum.tagdiv.com/the-theme-api/

 */
/*  ----------------------------------------------------------------------------
    add the parent style + style.css from this folder
 */


error_reporting(E_ALL);
ini_set('display_errors', '1');

global $FIBABC_DEVICE;

//includes
include_once get_stylesheet_directory() . '/helpers/AkamaiHelper.php';
include_once get_stylesheet_directory() . '/helpers/AMPHelper.php';
include_once get_stylesheet_directory() . '/helpers/BrightCoveHelper.php';
include_once get_stylesheet_directory() . '/helpers/HConcursosHelper.php';

function newspaper_custom_cat_pagination($slug, $pages = '', $range = 2)
{
    $showitems = ($range * 2) + 1;
    global $paged;
    if (empty($paged)) {
        $paged = 1;
    }

    if ($pages == '') {
        global $wp_query;
        $pages = $wp_query->max_num_pages;
        if (!$pages) {
            $pages = 1;
        }
    }

    if (1 != $pages) {
        echo "<div class='page-nav td-pb-padding-side'>";
        if ($paged > 2 && $paged > $range + 1 && $showitems < $pages) {
            echo "<a class=\"page\" href='" . site_url() . "/category/" . $slug . "/" . "'>&laquo;</a>";
        }
        if ($paged > 1 && $showitems < $pages) {
            echo "<a href='" . site_url() . "/category/" . $slug . "/" .  "?page=" . ($paged - 1) . "'>&lsaquo;</a>";
        }

        for ($i = 1; $i <= $pages; $i++) {
            if (1 != $pages && (!($i >= $paged + $range + 1 || $i <= $paged - $range - 1) || $pages <= $showitems)) {
                echo ($paged == $i) ? "<span class='current'>" . $i . "</span>" : "<a class=\"page\" href='" . site_url() . "/category/" . $slug . "/" .  "?page=" . $i . "' class='inactive' >" . $i . "</a>";
            }
        }

        //if ($paged < $pages && $showitems < $pages) echo "<a href='".site_url()."/category/" . $slug . "/" . "?page=".($paged+1)."'><i class=\"td-icon-menu-right\"></i></a>";
        //if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<a class=\"page\" href='".site_url()."/category/" . $slug . "/" ."?page=".$pages."'><i class=\"td-icon-menu-left\"></i></a>";
        echo "</div>\n";
    }
}

function newspaper_custom_tag_pagination($slug, $pages = '', $range = 2)
{
    $showitems = ($range * 2) + 1;
    //echo 'site_url:' . site_url();
    global $paged;
    if (empty($paged)) {
        $paged = 1;
    }

    if ($pages == '') {
        global $wp_query;
        $pages = $wp_query->max_num_pages;
        if (!$pages) {
            $pages = 1;
        }
    }

    if (1 != $pages) {
        echo "<div class='page-nav td-pb-padding-side'>";
        if ($paged > 2 && $paged > $range + 1 && $showitems < $pages) {
            echo "<a class=\"page\" href='" . site_url() . "/tag/" . $slug . "/" . "'>&laquo;</a>";
        }
        if ($paged > 1 && $showitems < $pages) {
            echo "<a href='" . site_url() . "/tag/" . $slug . "/" .  "?page=" . ($paged - 1) . "'>&lsaquo;</a>";
        }

        for ($i = 1; $i <= $pages; $i++) {
            if (1 != $pages && (!($i >= $paged + $range + 1 || $i <= $paged - $range - 1) || $pages <= $showitems)) {
                echo ($paged == $i) ? "<span class='current'>" . $i . "</span>" : "<a class=\"page\" href='" . site_url() . "/tag/" . $slug . "/" .  "?page=" . $i . "' class='inactive' >" . $i . "</a>";
            }
        }

        //if ($paged < $pages && $showitems < $pages) echo "<a href='".site_url()."/tag/" . $slug . "/" . "?page=".($paged+1)."'><i class=\"td-icon-menu-right\"></i></a>";
        //if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<a class=\"page\" href='".site_url()."/tag/" . $slug . "/" ."?page=".$pages."'><i class=\"td-icon-menu-left\"></i></a>";
        echo "</div>\n";
    }
}

/**
 * Obtiene el device que ha realizado la petici�n de headers enviadas por Akamai o por el /amp de la url
 * @return mixed
 */
function fibabc_get_device()
{
    global $FIBABC_DEVICE;

    if ($FIBABC_DEVICE && isset($FIBABC_DEVICE)) {
        return $FIBABC_DEVICE;
    }

    if (fibabc_is_amp_endpoint()) {
        $device = "amp";
    } else {
        $device = AkamaiHelper::GET_DEVICE();
    }

    $FIBABC_DEVICE = $device;

    return $FIBABC_DEVICE;
}


/**
 * Comprueba si la peticion es AMP
 * @return boolean
 */
function fibabc_is_amp_endpoint()
{
    return false !== get_query_var(FIBABC_AMP_QUERY_VAR, false);
}

if (!function_exists('getallheaders')) {
    function getallheaders()
    {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}

function fibabc_get_analytic_markup()
{
    global $post;
    global $wp_query;
    global $paged;
    global $wp;
    $meta_values = [];

    //Comunes
    $meta_values['report_suite'] = 'vocabces,voces';
    $meta_values['voc_se'] = 'cultura';
    //$meta_values['voc_s1']=str_replace("/","",get_blog_details()->path);
    $meta_values['voc_s1'] = 'fibabc';
    $meta_values['voc_s2'] = "";
    $meta_values['voc_pu'] = 'wordpress';
    $meta_values['scrollInfinito'] = 'false';
    $meta_values['voc_pr'] = '1';
    $meta_values['voc_pl'] = 'm-responsive';
    $meta_values['voc_idi'] = 'es';
    $meta_values['voc_ede'] = 'nacional';
    $meta_values['slot'] = $paged;
    $meta_values['voc_ate'] = 'no';


    //Resto
    $meta_values['voc_s3'] = '';
    $meta_values['voc_s4'] = '';
    $meta_values['voc_tn'] = 'portadilla';
    $meta_values['voc_tc'] = 'portadilla';
    $meta_values['voc_or'] = '';
    $meta_values['voc_au'] = '';
    $meta_values['voc_top'] = '';
    $meta_values['voc_fep'] = '';
    $meta_values['voc_fem'] = '';
    $meta_values['voc_tcnew'] = 'listado';

    if (is_single()) {
        $postType = get_post_type($post->ID);
        $postSlug = $post->post_name;
        //echo '<!-- GDP-POSTTYPE:' . $postType . ' -->';
        switch ($postType) {
            case 'noticias':
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';
                $meta_values['voc_s2'] = 'noticias';
                $meta_values['voc_tn'] = $postSlug;
                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'noticia';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'noticia-post';
                break;

            case 'blog':
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';
                $meta_values['voc_s2'] = 'blog';
                $meta_values['voc_tn'] = $postSlug;
                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'noticia';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'noticia-post';
                break;

            case 'cortometrajes':
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';
                $meta_values['voc_s2'] = 'cortos';
                $meta_values['voc_tn'] = $postSlug;
                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'video';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'video';
                break;
            case 'i-cortos':
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';
                $meta_values['voc_s2'] = 'i-cortos';
                $meta_values['voc_tn'] = $postSlug;
                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'video';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'video';
                break;

            case 'listados':
                $urlParams = $_SERVER['QUERY_STRING'];
                $meta_values['voc_tn'] = $urlParams;
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';

                $tipoCorto = '';
                if (isset($_GET['tipo'])) {
                    $tipoCorto = $_GET['tipo'];
                }
                $meta_values['voc_s2'] = $tipoCorto;

                $categoria = '';
                if (isset($_GET['categoria'])) {
                    $categoria = $_GET['categoria'];
                }
                $meta_values['voc_s3'] = $categoria;

                $genero = '';
                if (isset($_GET['genero'])) {
                    $genero = $_GET['genero'];
                }
                $meta_values['voc_s4'] = $genero;

                $pais = '';
                if (isset($_GET['pais'])) {
                    $pais = $_GET['pais'];
                }
                $meta_values['voc_tn'] = $pais;

                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'buscador';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'buscador';
                break;

            case '-60seg':
                $meta_values['voc_se'] = 'cultura';
                $meta_values['voc_s1'] = 'fibabc';
                $meta_values['voc_s2'] = '60seg';
                $meta_values['voc_tn'] = $postSlug;
                $meta_values['voc_pr'] = '1';
                $meta_values['voc_pl'] = 'm-responsive';
                $meta_values['voc_tc'] = 'video';
                $meta_values['voc_idi'] = 'es';
                $meta_values['voc_ede'] = 'nacional';
                $meta_values['voc_pu'] = 'wordpress';
                $meta_values['voc_tcnew'] = 'video';
                break;
        }


        /*$cat=fibabc_first_category($post->ID);
        if($cat)
            $meta_values['voc_s3']=$cat->slug;

        $meta_values['voc_tn']=$post->post_name;
        $meta_values['voc_tc']='noticia';
        $meta_values['voc_tcnew']='noticia-post';
        $meta_values['voc_fep']=str_replace(" ","",str_replace(":","",str_replace("-","",$post->post_date_gmt)));
        $meta_values['voc_fem']=str_replace(" ","",str_replace(":","",str_replace("-","",$post->post_modified_gmt)));
        $meta_values['voc_au']=get_userdata($post->post_author)->user_nicename;

        foreach(wp_get_post_tags($post->ID) as $post_tag)
        {
            $meta_values['voc_top'].=$post_tag->slug.",";
        }
        if(strlen($meta_values['voc_top'])>0 && substr($meta_values['voc_top'],strlen($meta_values['voc_top'])-1,1)==",")
        {
            $meta_values['voc_top']=substr($meta_values['voc_top'],0,strlen($meta_values['voc_top'])-1);
        }*/
    }

    /*if(is_category()){
        $queried_object = get_queried_object();
        $meta_values['voc_tn']=$queried_object->slug;
        $meta_values['voc_tc']='listado';
        $meta_values['voc_tcnew']='listado';

    }*/

    /*if(is_tag()){
        $queried_object = get_queried_object();
        $meta_values['voc_tn']=$queried_object->slug;
        $meta_values['voc_tc']='listado';
        $meta_values['voc_tcnew']='listado';
    }*/

    //done
    if (is_front_page()) {
        //if(is_home()){
        $meta_values['voc_se'] = 'cultura';
        $meta_values['voc_pr'] = '1';
        $meta_values['voc_pl'] = 'm-responsive';
        $meta_values['voc_idi'] = 'es';
        $meta_values['voc_pu'] = 'wordpress';
        $meta_values['voc_tn'] = 'portadilla';
        $meta_values['voc_tc'] = 'portadilla';
        $meta_values['voc_tcnew'] = 'portadilla';
        $meta_values['voc_s1'] = 'fibabc';
    }

    /*
    if(is_author()){
        $meta_values['voc_se']='cultura';
        $queried_object = get_queried_object();
        $blog_author=get_userdata($queried_object->ID);
        $meta_values['voc_tn']=$blog_author->user_nicename;
        $meta_values['voc_tc']='listado';
        $meta_values['voc_tcnew']='listado';
        $meta_values['voc_s1'] = 'fibabc';
    }*/

    /*if(is_search()){
        $meta_values['voc_tn'] = sanitize_title(get_search_query());
        $meta_values['voc_tc']='buscador';
        $meta_values['voc_tcnew']='buscador';
    }*/

    //done
    if (is_404()) {
        $meta_values['voc_se'] = 'cultura';
        $meta_values['voc_tn'] = 'failover';
        $meta_values['voc_tc'] = 'portadilla';
        $meta_values['voc_tcnew'] = 'error';
        $meta_values['voc_s1'] = '';
        $meta_values['voc_s2'] = '';
        $meta_values['voc_pr'] = '1';
        $meta_values['voc_pl'] = 'm-responsive';
        $meta_values['voc_pu'] = 'wordpress';
        $meta_values['voc_idi'] = 'es';
    }

    $current_slug = add_query_arg(array(), $wp->request);
    //echo '<!-- GDP:' . $current_slug . ' -->';

    switch ($current_slug) {
        case 'cortos':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'cortos';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'i-cortos':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'i-cortos';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case '60seg':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = '60seg';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'invitados':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'filmoteca';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'inscripcion-cortometraje':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'inscripcion-corto';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'inscripcion-icorto':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'inscripcion-i-corto';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'inscripcion-60segs':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'inscripcion-60segs';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'inscripcion-3-botones':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'inscripcion-3-botones';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'bases':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'bases';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'jurado':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'jurado';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'finalistas':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'finalistas';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'recomendaciones-fibabc':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'recomendaciones-fibabc';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'palmares':

            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'palmares';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'staff':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'staff';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'noticias':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'noticias';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;

        case 'blogs':
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';
            $meta_values['voc_s2'] = 'blog';
            $meta_values['voc_tn'] = 'portadilla';
            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'portadilla';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'portadilla';
            break;



        case 'listados':
            $urlParams = $_SERVER['QUERY_STRING'];
            $meta_values['voc_tn'] = $urlParams;
            $meta_values['voc_se'] = 'cultura';
            $meta_values['voc_s1'] = 'fibabc';

            $tipoCorto = '';
            if (isset($_GET['tipo'])) {
                $tipoCorto = $_GET['tipo'];
            }
            $meta_values['voc_s2'] = $tipoCorto;

            $categoria = '';
            if (isset($_GET['categoria'])) {
                $categoria = $_GET['categoria'];
            }
            $meta_values['voc_s3'] = $categoria;

            $genero = '';
            if (isset($_GET['genero'])) {
                $genero = $_GET['genero'];
            }
            $meta_values['voc_s4'] = $genero;

            $pais = '';
            if (isset($_GET['pais'])) {
                $pais = $_GET['pais'];
            }
            $meta_values['voc_tn'] = $pais;

            $meta_values['voc_pr'] = '1';
            $meta_values['voc_pl'] = 'm-responsive';
            $meta_values['voc_tc'] = 'buscador';
            $meta_values['voc_idi'] = 'es';
            $meta_values['voc_ede'] = 'nacional';
            $meta_values['voc_pu'] = 'wordpress';
            $meta_values['voc_tcnew'] = 'buscador';
            break;
    }

    return apply_filters('fibabc_meta_values', $meta_values);
}

function getImageByAttachmentId($attachmentId)
{
    $retVal = '';
    if (!empty($attachmentId)) {
        $image_url = wp_get_attachment_image_src($attachmentId, 'full');
        if ((!empty($image_url)) && (is_array($image_url)) && (isset($image_url[0]))) {
            $retVal = $image_url[0];
        }
    }
    return $retVal;
}

function fibabc_first_category($mypost_id = false)
{
    global $post;
    if (class_exists('WPSEO_Primary_Term')) {
        $cat = new WPSEO_Primary_Term('category', $mypost_id);
        $cat = $cat->get_primary_term();
        if (isset($cat) && $cat) {
            return get_term($cat);
        }
    }
    return get_category(wp_get_post_categories($mypost_id, array('orderby' => 'term_id'))[0]);
}

//add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles', 1);
add_action('wp_enqueue_scripts', 'theme_enqueue_styles', 1001);
function theme_enqueue_styles()
{
    wp_enqueue_style('td-theme', get_template_directory_uri() . '/style.css', '', TD_THEME_VERSION, 'all');
    wp_enqueue_style('td-theme-child', get_stylesheet_directory_uri() . '/style.css', array('td-theme'), TD_THEME_VERSION . 'c', 'all');
}


add_action('wp_enqueue_scripts', 'enqueue_load_fa');
function enqueue_load_fa()
{
    wp_enqueue_style('load-fa', get_stylesheet_directory_uri() . '/css/fontawesome.min.css');
}

/*
add_action( 'wp_enqueue_scripts', 'enqueue_combobox_styles', 1002);
function enqueue_combobox_styles() {
    wp_enqueue_style('jquery-ui-combobox', get_stylesheet_directory_uri() . '/jquery-ui-combobox.css' );
}*/


function amp_fibabc_show_patros($part)
{
    $showEnv = get_option('show_environment', '');
    if ($showEnv == 'PRO') {
        $strPathImagesPatros = '/wp-content/uploads/sites/14/2019/09/';
        $strPathImagesPatrosNew = '/wp-content/uploads/sites/14/2019/11/';
        //        $strPathImagesPatrosOei = '/wp-content/uploads/sites/14/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/23/2020/12/';
    } else {
        $strPathImagesPatros = '/wp-content/uploads/sites/8/2019/09/';
        $strPathImagesPatrosNew = '/wp-content/uploads/sites/8/2019/11/';
        //        $strPathImagesPatrosOei = '/wp-content/uploads/sites/8/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/19/2020/12/';
    }

    if ($part == 'header') {
        return '
        <div class="' . $part . '-amp-patro-content">
            <a href="http://www.institutodelcinecanarias.es/" target="_blank"><amp-img src="' . $strPathImagesPatros . 'cinecanarias.jpg" width="40" height="40" class="' . $part . '-amp-bottom-patro ' . $part . '-patro-dos"></amp-img></a>
            <a href="https://www.institutodelcine.es/" target="_blank"><amp-img src="' . $strPathImagesPatros . 'cinemadrid.jpg" width="40" height="40" class="' . $part . '-amp-bottom-patro ' . $part . '-patro-tres"></amp-img></a>
            <a href="http://www.oei.es/" target="_blank"><amp-img src="' . $strPathImagesPatrosOei . 'oei.jpg" width="80" height="40" class="' . $part . '-amp-bottom-patro ' . $part . '-patro-uno"></amp-img></a>
        </div>';
    } elseif ($part == 'footer') {
        return '<p class="patro-title">Colaboran:</p>
        <div class="' . $part . '-amp-patro-content">
            <a href="http://www.laserfilm.net/" target="_blank"><amp-img src="' . $strPathImagesPatros . 'laserfilm.jpg" width="78" height="39" class="' . $part . '-amp-bottom-patro  ' . $part . '-patro-dos"></amp-img></a>
            <a href="http://www.promofest.org/" target="_blank"><amp-img src="' . $strPathImagesPatros . 'promofest.jpg" width="87" height="39" class="' . $part . '-amp-bottom-patro  ' . $part . '-patro-tres"></amp-img></a>
        </div>';
    }
}



function amp_fibabc_show_vote_table($postId)
{
    $html = '';
    if (!empty($postId)) {
        $urlForVote = get_permalink($postId);

        $html .= '
        <a id="tableVotar" href="' . $urlForVote . '">
            <table class="td-review valora-cuadro">
                <tbody>
                    <tr class="td-review-footer rate_stars">
                        <td class="td-review-summary ancho100 valora-borde">
                            <div class="td-review-summary-content valora-content">
                                <ul class="valora-ul">
                                    <li class="valora-tipo">
                                    <span class="valora-partes">
                                        <span class="valora-estilo">
                                            <strong class="color-rojo">VOTA </strong>este corto
                                        </span>
                                    </span>
                                    <span class="valora-partes">
                                          <span id="starsSpan">
                                              <span class="corchetes">[</span>
                                                  <i class="td-icon-star-empty td-icon-star-link-vote"></i>
                                                  <i class="td-icon-star-empty td-icon-star-link-vote"></i>
                                                  <i class="td-icon-star-empty td-icon-star-link-vote"></i>
                                                  <i class="td-icon-star-empty td-icon-star-link-vote"></i>
                                                  <i class="td-icon-star-empty td-icon-star-link-vote"></i>
                                              <span class="corchetes">]</span>
                                          </span> 
                                    </span>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </a>';
    }
    return $html;
}
function amp_fibabc_show_post_generos($postId)
{
    $postType = get_post_type($postId);
    $html = '';
    if (isset($postId)) {
        switch ($postType) {
            case 'cortometrajes':
                $label = 'cortometrajes';
                $linkText = '/cortos/';
                $doLinkListados = true;
                break;
            case 'i-cortos':
                $label = 'i-cortos';
                $linkText = '/i-cortos/';
                $doLinkListados = true;
                break;
            case '-60seg':
                $label = '-60seg';
                $linkText = '/60seg/';
                $doLinkListados = true;
                break;

            case 'invitados':
                $label = 'filmoteca';
                $linkText = '/filmoteca/';
                $doLinkListados = false;
                break;

            default:
                $label = 'cortometrajes';
                $linkText = '/cortos/';
                $doLinkListados = true;
                break;
        }

        $html .= '<ul class="td-category-amp">
        <li class="entry-category tipo">';
        if ($doLinkListados) {
            $linkHTMLType = 'href="' . $linkText . '"';
            $linkHTMLCategory = 'href="/listados/?categoria=' . get_post_meta($postId, 'categoria', true) . '"';
        }
        $html .= '<a ' . $linkHTMLType . ' >'  . strtoupper($label) . '</a>
        </li>
        <li class="entry-category entry-category-con-hover categoria">
            <a rel="nofollow" ' . $linkHTMLCategory . '>
                ' . get_post_meta($postId, 'categoria', true) . '</a>
        </li>';

        $valuesGeneros = CFS()->get('genero');
        $indexGeneros = 0;
        foreach ($valuesGeneros as $key => $label) {
            if ($indexGeneros < 2) {
                if ($doLinkListados) {
                    $html .= '<li class="entry-category entry-category-con-hover categoria"><a rel="nofollow" href="/listados/?genero=' . $key . '">' . $label . '</a></li>';
                } else {
                    $html .= '<li class="entry-category entry-category-con-hover categoria"><a rel="nofollow" >' . $label . '</a></li>';
                }
            }
            $indexGeneros++;
        }

        if (get_post_meta($postId, 'estrenado_en_espana', true) === '1') {
            if ($doLinkListados) {
                $html .= '<li class="entry-category"><a rel="nofollow" href="/listados/?estrenado_en_espana=1" class="noestrenado">No estrenado en España</a></li>';
            } else {
                $html .= '<li class="entry-category"><a rel="nofollow" class="noestrenado">No estrenado en España</a></li>';
            }
        }

        //        $editado_con_kinemaster = get_post_meta($postId, 'editado_con_kinemaster', true);
        //        if ($editado_con_kinemaster == true) {
        //            $html .= '<li class="entry-category"><a href="" class="pastilla-dotted">KINEMASTER</a></li>';
        //        }

        $es_finalista = get_post_meta($postId, 'es_finalista', true);
        if ($es_finalista == true) {
            $html .= '<li class="entry-category" id="li-es-finalista"><a rel="nofollow" href="' . get_site_url() . '/finalistas/" class="enlace-es-finalista">FINALISTA</a></li>';
        }
        $html .= '</ul>';
    }
    return $html;
}

function amp_fibabc_show_post_premios()
{
    $html = '';
    $valuesPremios = CFS()->get('premios');
    if ((isset($valuesPremios)) && (count($valuesPremios) > 0)) {
        $imgUrl = getImageByAttachmentId(2095); //claqueta.svg

        foreach ($valuesPremios as $key => $labelPremio) {
            $html .= '<div class="titulo-premio titulo-premio-detalle-video">';
            $html .= '
            <amp-img
                width="35" height="24" src="' . get_site_url() . $imgUrl . '"
                alt="" class="titulo-premio-icono detalle-de-video">
            </amp-img>';
            $html .= '  ' . $labelPremio;
            $html .= '</div>';
        }
        $html .= '<div class="clearfix"></div>';
    }
    return $html;
}

function amp_fibabc_show_post_director($postId)
{
    $html = '';
    if ((!empty($postId)) && (!empty(get_post_meta($postId, 'director', true)))) {
        $director = get_post_meta($postId, 'director', true);
        $html .= '[ ' . esc_html($director) . ' ]';
    }
    return $html;
}


function amp_fibabc_show_post_video($postId)
{
    $htmlVideo = '';
    if ((!empty($postId)) && (!empty(get_post_meta($postId, 'brightcove_id', true)))) {
        $url = '';
        $tags = array();
        $showEnv = get_option('show_environment', '');
        if ($showEnv == 'PRO') {
            $bcHelper = new BrightCoveHelper($tags, $url, 'prod');
        } else {
            $bcHelper = new BrightCoveHelper($tags, $url, 'dts');
        }

        $accountId = $bcHelper->getAccountId();

        $htmlVideo .= '
        <!-- @@@ BEGIN BRIGHTCOVE PLAYER @@@-->
        <div class="bc-video">
            <amp-brightcove 
            data-account="' . $accountId . '" 
            data-player="Bki6qnWf"
            data-video-id="' . get_post_meta($postId, 'brightcove_id', true) . '" 
            layout="responsive" 
            data-param-bumperId="6200235293001"
            width="696" height="464"></amp-brightcove>
        </div>
        <!-- @@@ END BRIGHTCOVE PLAYER @@@-->';
    }
    return $htmlVideo;
}

function amp_fibabc_show_post_content($postId)
{
    $html = null;
    $dataToShow = array('cortometrajes', 'i-cortos', '-60seg', 'invitados');

    if ((!empty($postId)) && (!empty(get_post($postId))) && (in_array(get_post_type($postId), $dataToShow))) {
        echo '<!-- AMP-NEWSPAPER \amp-newspaper-theme\template\single.php -->';

        $html = '';
        $postType = get_post_type($postId);

        //        echo '<!-- postType ';
        //        var_dump($postType);
        //        echo '-->';

        $mediaVotesVideo = null;
        //$rankVideo = null;
        $rankSummatory = null;
        $jsonHcResponse = getMasVotados($postType);

        if ($jsonHcResponse) {
            $apiHcData = $jsonHcResponse[0]['options'];
            $candidatoId = get_post_meta($postId, 'candidato_id', true);
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));

            //            echo '<!-- HC_DATA:';
            //            var_dump($apiHcData[$key]);
            //            echo '-->';

            if (isset($apiHcData[$key])) {
                $mediaVotesVideo = $apiHcData[$key]['media_votes'];
                //$rankVideo = $apiHcData[$key]['rank'];
                $rankSummatory = $apiHcData[$key]['rank_summatory'];
            }
        }

        $htmlCopa = '';
        if (!empty(get_option('show_copa', null)) && !empty(get_post_meta($postId, 'brightcove_views', true))) {
            $showCopa = get_option('show_copa');
            $showCopa = (int)$showCopa;
            $video_view = get_post_meta($postId, 'brightcove_views', true);
            $video_view = (int)$video_view;
            if (($video_view > $showCopa)) {
                $htmlCopa .= '<div id="content-copa"><div id="copa"><strong>Más de 1000</strong> visualizaciones</div></div>';
            }
        }

        $htmlVisualizaciones = '';
        if (!empty(get_post_meta($postId, 'brightcove_views', true))) {
            $brightcove_views = get_post_meta($postId, 'brightcove_views', true);
            $brightcove_views = (int)$brightcove_views;
            if ($brightcove_views == 1) {
                $strVez =  'vez';
            } else {
                $strVez = 'veces';
            }

            $htmlVisualizaciones .= '
            <li class="reproducciones">
                Se ha visto: <strong>' . $brightcove_views . '</strong> ' . $strVez . '                                     
            </li>';
        }

        $htmlVotos = '';
        //if(!empty($rankVideo)){
        if (!empty($rankSummatory)) {
            $rankSummatory = intval($rankSummatory);
            //$rankVideo = intval($rankVideo);

            //            $htmlVotos .= '
            //            <li class="votos">
            //                Votos acumulados: <strong id="votosAcumulados">' . $rankVideo . '</strong>
            //            </li>';

            $htmlVotos .= '
            <li class="votos">
                Votos acumulados: <strong id="votosAcumulados">' . $rankSummatory . '</strong>
            </li>';
        }

        if (!empty($mediaVotesVideo)) {
            $mediaVotesVideo = intval($mediaVotesVideo);
        } else {
            $mediaVotesVideo = 0;
        }
        $strStars = printStarsValorados($mediaVotesVideo);
        $infoText = '<div class="td-review-final-star voc_widget-stars">';
        $infoText .= $strStars;
        $infoText .= '</div> ';

        $html .= '
        <table class="td-review cuadro-info">
            <tbody>
                <tr class="td-review-footer rate_stars">
                    <td class="td-review-summary">
                        <div class="td-review-summary-content">
                            <ul>
                                ' . $htmlCopa . '                                 
                                ' . $htmlVisualizaciones . '                                    
                                ' . $htmlVotos . ' 
                            </ul>
                        </div>
                    </td>
                    
                </tr>';

        if (get_post_type($postId) != 'invitados') {
            $html .= '
            <tr class="td-review-footer rate_stars">
                <td class="td-review-score">
                    <div class="td-review-overall">
                        <div id="valoracionesAcumuladas" class="td-review-final-score">' . $mediaVotesVideo . '</div>
                        ' . $infoText . '
                        <span><strong>PUNTUACIÓN <br> MEDIA VOTANTES</strong></span>
                    </div>
                </td>
            </tr>';
        }
        $html .= '</tbody>
        </table>';

        $htmlOpinionCritica = '';
        if (!empty(get_post_meta($postId, 'opinion_critica', true))) {
            $opinion_critica = get_post_meta($postId, 'opinion_critica', true);
            $htmlOpinionCritica .= '
            <table class="td-review td-review-opinion">
              <tbody>
                  <tr>
                      <td class="td-review-summary" style="border: 0px solid white; margin: 0px; padding: 0px; font-size: 14px;list-style-type: none; background: #fff ">
                          <div style="">
                          <li><strong>Opinión de la crítica de ABC:</strong><br>' . $opinion_critica . '</li>                      
                          </div>
                      </td>
                  </tr>
              </tbody>
            </table>';
        }

        if (!empty(get_post_meta($postId, 'sinopsis', true))) {
            $sinopsis = get_post_meta($postId, 'sinopsis', true);
            $sinopsis = '<li><strong>Sinopsis:</strong> ' . $sinopsis . '<hr class="hr-amp"></li>';
        }

        $htmlDuracion = '';
        if ((!empty(get_post_meta($postId, 'duracion', true))) && (!empty(get_post_meta($postId, 'duracion_seg', true)))) {
            $formato = 'seg.';
            $duracionM = get_post_meta($postId, 'duracion', true);
            if ($duracionM !== '00' && $duracionM !== '') {
                $formato = 'min.';
            }
            $htmlDuracion = '<li><strong>Duración:</strong> ' . get_post_meta($postId, 'duracion', true) . ':' . get_post_meta($postId, 'duracion_seg', true) . ' ' . $formato . '</li>';
        }

        $valuesPaises = CFS()->get('pais');
        $countPaises = count($valuesPaises);
        $htmlPaises = '';
        if ($countPaises > 0) {
            $i = 1;
            foreach ($valuesPaises as $key => $label) {
                $strComaAndSpace = '';
                if ($i < $countPaises) {
                    $strComaAndSpace = ' / ';
                }
                $strLinkPaises .= '<a href="/listados/?pais=' . $key . '" class="enlace-pais">' . $label . '</a>' . $strComaAndSpace;
                $i++;
            }
            $htmlPaises = '<li><strong>País de Producción:</strong> ';
            $htmlPaises .= $strLinkPaises;
            $htmlPaises .= '</li>';
        }

        $reparto = '';
        if (!empty(get_post_meta($postId, 'reparto', true))) {
            $reparto = '<li><strong>Reparto:</strong> ' . get_post_meta($postId, 'reparto', true) . '</li>';
        }

        $guion = '';
        if (!empty(get_post_meta($postId, 'guion', true))) {
            $guion = '<li><strong>Guión:</strong> ' . get_post_meta($postId, 'guion', true) . '</li>';
        }

        $direccion_fotografia = '';
        if (!empty(get_post_meta($postId, 'director_de_fotografia', true))) {
            $direccion_fotografia = '<li><strong>Dirección de Fotografía:</strong> ' . get_post_meta($postId, 'director_de_fotografia', true) . '</li>';
        }

        $musica = '';
        if (!empty(get_post_meta($postId, 'musica', true))) {
            $musica = '<li><strong>Música:</strong> ' . get_post_meta($postId, 'musica', true) . '</li>';
        }

        $productora = '';
        if (!empty(get_post_meta($postId, 'productora', true))) {
            $productora = '<li><strong>Productora:</strong> ' . get_post_meta($postId, 'productora', true) . '</li>';
        }

        $distribucion = '';
        if (!empty(get_post_meta($postId, 'distribucion', true))) {
            $distribucion = '<li><strong>Distribución:</strong> ' . get_post_meta($postId, 'distribucion', true) . '</li>';
        }

        $fecha_estreno = '';
        if (!empty(get_post_meta($postId, 'fecha_estreno', true))) {
            $fecha_estreno = '<li><strong>Fecha de Estreno:</strong> ' . get_post_meta($postId, 'fecha_estreno', true) . '</li>';
        }


        if (!empty($htmlOpinionCritica)) {
            $html .= $htmlOpinionCritica;
        }

        $html .= '
        <ul class="video-ficha td-pb-span6">';
        $html .= '' . $sinopsis . '
            ' . $htmlDuracion . '
            ' . $htmlPaises . '
            ' . $reparto . '
            ' . $guion . '
            ' . $direccion_fotografia . '
            ' . $musica . '
            ' . $productora . '
            ' . $distribucion . '
            ' . $fecha_estreno . '
        </ul>';
    }
    return $html;
}



function fibabc_getUserIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

/*
function debug_post_types() {
    ChromePhp::log('Post types registrados:');
    ChromePhp::log(get_post_types(array()));
}

add_action('plugins_loaded', 'debug_post_types');
*/

// load config file
// $configFile = __DIR__ . '/fibabac_includes/config/config.' . strtolower($_ENV["ENVIRON"]) . '.php';
// include $configFile;

// if (!isset($config) || empty($config)) {
//     throw new Exception('can not load config file: ' . $configFile);
// }

// // Logger para chrome, solo se activa si tenemos el parametro fibabc_debug=1
// require_once 'fibabac_includes/lib/chromePhp.php';

// Forzar overrides de clases y carga de clases custom
//require_once __DIR__.'/overrides.php';

// // Debug para queries
// require_once 'debug.php';

// // Herramientas varias
// require_once 'fibabac_includes/lib/tools.php';

// // Config y JS
// require_once 'fibabac_includes/config/layoutConfig.php';
// require_once 'fibabac_includes/config/javascripts.php';

// require_once __DIR__.'/fibabac_includes/repository/PostQueryBuilder.php';

// // Register custom widgets
// require_once __DIR__.'/fibabac_includes/widgets/register-widgets.php';

// // Init Brightcove client
// require_once __DIR__.'/fibabac_includes/lib/brightcove.php';

// // Managers para conteo de visualizaciones de cortos
// require_once __DIR__.'/fibabac_includes/controller/pageViewCountController.php';

// // API interna
// require_once __DIR__.'/fibabac_includes/controller/internalApiController.php';

// // Funciones de busqueda y otros
// require_once 'fibabac_includes/repository/postRepository.php';

// // Listados y busqueda
// require_once 'fibabac_includes/controller/listadoCortosController.php';

// // Metas de usuario en Admin
// require_once 'fibabac_includes/controller/adminMetaUserController.php';

// // Managers de registro
// require_once 'fibabac_includes/controller/registroFormControler.php';
// require_once 'fibabac_includes/validation/registroValidations.php';

// // Managers de login
// require_once 'fibabac_includes/controller/loginFormController.php';
// require_once 'fibabac_includes/validation/loginValidation.php';

// // Managers de inscripcion
// require_once 'fibabac_includes/controller/inscripcionPageController.php';
// require_once 'fibabac_includes/controller/inscripcionFormController.php';
// require_once 'fibabac_includes/validation/inscripcionValidation.php';

// // FIBAC Functions
// require_once 'fibacFunctions.php';

require_once get_stylesheet_directory() . '/fibabac_includes/config/config.' . strtolower(defined('ENVIRON') ? ENVIRON : 'pro') . '.php';
// echo get_stylesheet_directory() . '/fibabac_includes/config/config.' . strtolower(ENVIRON) . '.php';

if (!isset($config) || empty($config)) {
    throw new Exception('can not load config file: ' . $configFile);
}

// Logger para chrome, solo se activa si tenemos el parametro fibabc_debug=1
// require_once 'fibabac_includes/lib/chromePhp.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/lib/chromePhp.php';

// Forzar overrides de clases y carga de clases custom
// require_once 'overrides.php';
require_once  get_stylesheet_directory() . '/overrides.php';

// Debug para queries
// require_once 'debug.php';
require_once  get_stylesheet_directory() . '/debug.php';

// Herramientas varias
// require_once 'fibabac_includes/lib/tools.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/lib/tools.php';

// Config y JS
// require_once 'fibabac_includes/config/layoutConfig.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/config/layoutConfig.php';
// require_once 'fibabac_includes/config/javascripts.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/config/javascripts.php';

// require_once 'fibabac_includes/repository/PostQueryBuilder.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/repository/PostQueryBuilder.php';

// Register custom widgets
// require_once 'fibabac_includes/widgets/register-widgets.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/widgets/register-widgets.php';

// Init Brightcove client
// require_once 'fibabac_includes/lib/brightcove.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/lib/brightcove.php';

// Managers para conteo de visualizaciones de cortos
// require_once 'fibabac_includes/controller/pageViewCountController.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/pageViewCountController.php';

// API interna
// require_once 'fibabac_includes/controller/internalApiController.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/internalApiController.php';

// Funciones de busqueda y otros
// require_once 'fibabac_includes/repository/postRepository.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/repository/postRepository.php';

// Listados y busqueda
// require_once 'fibabac_includes/controller/listadoCortosController.php';
//require_once  get_stylesheet_directory() . '/fibabac_includes/controller/listadoCortosController.php';

// Metas de usuario en Admin
// require_once 'fibabac_includes/controller/adminMetaUserController.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/adminMetaUserController.php';

// Managers de registro
// require_once 'fibabac_includes/controller/registroFormControler.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/registroFormControler.php';
// require_once 'fibabac_includes/validation/registroValidations.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/validation/registroValidations.php';

// Managers de login
// require_once 'fibabac_includes/controller/loginFormController.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/loginFormController.php';
// require_once 'fibabac_includes/validation/loginValidation.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/validation/loginValidation.php';

// Managers de inscripcion
// require_once 'fibabac_includes/controller/inscripcionPageController.php';
// require_once  get_stylesheet_directory() . '/fibabac_includes/controller/inscripcionPageController.php';
// require_once 'fibabac_includes/controller/inscripcionFormController.php';
require_once  get_stylesheet_directory() . '/fibabac_includes/controller/inscripcionFormController.php';
// require_once 'fibabac_includes/validation/inscripcionValidation.php';
//require_once  get_stylesheet_directory() . '/fibabac_includes/validation/inscripcionValidation.php';

require_once  get_stylesheet_directory() . '/fibabac_includes/controller/DraftToPublishController.php';

require_once  get_stylesheet_directory() . '/helpers/UpdateBCViewsField.php';

// FIBAC Functions
// require_once 'fibacFunctions.php';
require_once  get_stylesheet_directory() . '/fibacFunctions.php';

add_filter('script_loader_tag', 'cargar_after_voonto', 10, 3);
function cargar_after_voonto($tag, $handle, $src)
{
    /*var_dump('<pre>',$tag);
    var_dump($handle);
    var_dump($src,'</pre>');*/

    //    echo "<!-- <pre>cargar_after_voonto:";
    //    var_dump($handle);
    //    var_dump($src);
    //    echo "</pre> -->";

    //global $voontoScriptLoads;
    //$handle === 'contact-form-7' ||
    if (
        $handle === 'jquery-form'
        || $handle === 'tp-tools'
        || $handle === 'revmin'
        || $handle === 'td-site-min'
        || $handle === 'comment-reply'
        || $handle === 'wp-embed'
        || $handle === 'wpb_composer_front_js'
        || $handle === 'jquery-core'
        || $handle === 'jquery-migrate'
        || $handle === 'waypoints'
        || $handle === 'vc_accordion_script'
        || $handle === 'vc_tta_autoplay_script'
        || $handle === 'vc_tabs_script'
        || $handle === 'underscore'
        || $handle === 'backbone'
        || $handle === 'a3-pvc-backbone'
    ) {
        if (!is_admin()) {
            //$tag = '<script>Voonto.ready.then(function(app) { app.load( "' . esc_url( $src ) . '"); });</script>';

            wp_dequeue_script($handle);
            wp_deregister_script($handle);

            //$scriptTag = "<script type='text/javascript' src='$src'></script>";
            /*if (!array_key_exists($handle, $voontoScriptLoads)) {
                //$voontoScriptLoads[$handle] = $scriptTag;
                $voontoScriptLoads[$handle] = $src;


                $tag = '<script>Voonto.ready.then(function(app){';
                foreach($voontoScriptLoads as $key=>$value){
                    $tag .= 'app.load("'.$value.'");';
                }
                $tag .= '});</script>';
            }*/

            $tag = '';
        }
    }

    return $tag;
}

function fibabc_add_metrics()
{
    global $post;

    if (is_preview()) {
        return;
    }

    if (is_single() && !fibabc_is_amp_endpoint() && get_post_status() == "publish") {
        wp_register_script('fibabc_metrics', get_stylesheet_directory_uri() . '/js/metrics.js', array(), '4.10.0', true);
        $tag = preg_replace('/[^a-zA-Z0-9]/m', "", str_replace("/", "", get_blog_details()->path));
        $wpmetric_array = array(
            'id' => get_current_blog_id() . "." . $post->ID,
            'title' => $post->post_title,
            'tags' => $tag . ",webabc",
            'blogTitle' => get_bloginfo('name')
        );
        wp_localize_script('fibabc_metrics', 'wpmetric', $wpmetric_array);
        wp_enqueue_script('fibabc_metrics');
    }
}
add_action('wp_enqueue_scripts', 'fibabc_add_metrics');

/*
add_action( 'wp_enqueue_scripts', 'ajax_widget_destacados_enqueue_script' );
function ajax_widget_destacados_enqueue_script() {
    wp_enqueue_script( 'filtros-widget-destacados-vocento', get_stylesheet_directory_uri() . '/js/filtros-widget-destacados-vocento.js', array('jquery'), '3.4.1', true );
}*/

//add_action('init', 'widget_destacados_request_handler');
function listarVideos()
{
    if ($handle = opendir(ABSPATH . '/wp-content/uploads/videosfibabc_temp/')) {
        while (false !== ($entry = readdir($handle))) {
            if ($entry != "." && $entry != "..") {
                echo '<a href="/wp-content/uploads/videosfibabc_temp/' . $entry . '">' . $entry . '</a><br/>';
            }
        }
        closedir($handle);
    }
}

function show_fibabc_mobile_patros()
{
    $showEnv = get_option('show_environment', '');
    if ($showEnv == 'PRO') {
        $strPathImagesPatros = '/wp-content/uploads/sites/14/2019/09/';
        //        $strPathImagesPatrosOei = '/wp-content/uploads/sites/14/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/23/2020/12/';
    } else {
        $strPathImagesPatros = '/wp-content/uploads/sites/8/2019/09/';
        //        $strPathImagesPatrosOei = '/wp-content/uploads/sites/8/2020/10/';
        $strPathImagesPatrosOei = '/wp-content/uploads/sites/19/2020/12/';
    } ?>
    <div class="patros-movil">
        <div class="patroscell1">
            <a href="http://www.institutodelcinecanarias.es/" alt="" target="_blank">
                <img class="logospatros" src="<?php echo $strPathImagesPatros; ?>cinecanarias.jpg" alt="">
            </a>
        </div>
        <div class="patroscell2">
            <a href="http://www.institutodelcine.es/" alt="" target="_blank">
                <img class="logospatros" src="<?php echo $strPathImagesPatros; ?>cinemadrid.jpg" alt="">
            </a>
        </div>
        <div class="patroscell">
            <a href="http://www.oei.es/" alt="" target="_blank">
                <img class="logospatros" src="<?php echo $strPathImagesPatrosOei; ?>oei.jpg" alt="">
            </a>
        </div>
    </div>
    <?php
}

function fibabc_upload_bc($data, $files, $type, $uploadedfile, $filenameVideo)
{
    $uploadPath = '/wp-content/uploads/videosfibabc_temp/';
    $uploads_dir = ABSPATH . $uploadPath;
    $uploads_tmp_dir = '/NFS/misc/ms/abc/tmp_upload/';
    $success = true;
    $idVideo = null;
    try {
        if (!file_exists($uploads_dir)) {
            if (!mkdir($uploads_dir, 0777, true) && !is_dir($uploads_dir)) {
                $success = false;
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $uploads_dir));
            }
        }

        if (!file_exists($uploads_tmp_dir)) {
            if (!mkdir($uploads_tmp_dir, 0777, true) && !is_dir($uploads_tmp_dir)) {
                $success = false;
                //var_dump('inicialmente no pude crear el tmp_upload');
                throw new \RuntimeException(sprintf('Directory tmp_upload "%s" was not created', $uploads_tmp_dir));
            }
        }

        if (!file_exists($uploads_dir)) {
            if (!mkdir($uploads_dir, 0777, true) && !is_dir($uploads_dir)) {
                $success = false;
                throw new \RuntimeException(sprintf('Directory "%s" was not created', $uploads_dir));
            }
        }
        $handle = fopen($uploads_tmp_dir . $filenameVideo, 'a');
        $respfwrite = fwrite($handle, $uploadedfile);
        if ($respfwrite === false) {
            $success = false;
            throw new \RuntimeException(sprintf('Cant write in "%s"', $uploads_dir));
        } else {
            $respuesta = copy($uploads_tmp_dir . $filenameVideo, str_replace('//', '/', $uploads_dir . $filenameVideo));
            if ($respuesta) {
                $tags = array(
                    '505_Cultura_cultura/main',
                    'X:No_Publicar',
                    'PROY:FIBABC_DECIMA_EDICION',
                    'SECCION:' . $type
                );

                $metaData = array(
                    'name' => utf8_encode($data['ctitulo']),
                    'long_description' => $data['sinopsis'],
                    'tags' => bc_tags($tags),
                    'state' => 'INACTIVE'
                );

                $showEnv = get_option('show_environment', '');
                if ($showEnv == 'PRO') {
                    $urlBlog = get_option('fibabc_url_edition', '');
                    //$urlBlog = 'http://fibabc2020.abc.es';
                } else {
                    $urlBlog = 'http://des-fibabc.abc.es';
                }

                /* BRIGHTCOVE upload */
                $url = $urlBlog . $uploadPath;

                if ($showEnv == 'PRO') {
                    $bc = new BrightCoveHelper($tags, $url, 'prod');
                } else {
                    $bc = new BrightCoveHelper($tags, $url, 'dts');
                }

                $bc->setHost($urlBlog);
                $uploadedfileURL = $urlBlog . $uploadPath . $filenameVideo;
                $idVideo = $bc->createVideo($uploadedfileURL, $metaData);
            } else {
                $success = false;
                //                throw new \RuntimeException(sprintf('Error copying file in "%s"', $uploads_dir));
            }
        }

        fclose($handle);
        if (file_exists($uploads_tmp_dir  . $filenameVideo)) {
            unlink($uploads_tmp_dir  . $filenameVideo);
        }

        //file_put_contents(ABSPATH.'/wp-content/uploads/videosfibabc_temp/'.$filenameVideo, $uploadedfile);
        //echo "Upload URL: ".$uploadedfileURL."\n";
        //echo "idVideo : ".$idVideo."\n";
        //echo "host : ".get_bloginfo('wpurl')."\n";
    } catch (Exception $e) {
        $success = false;
        //        $file =  get_bloginfo('wpurl').'/wp-content/uploads/videosfibabc_temp/'.'brigthcove.log';
        //        $message = 'Excepción capturada: '.  $e->getMessage(). "\n";
        //        file_put_contents($file, $message, FILE_APPEND);
        //        die();
    }

    $infoReturn['success'] = $success;
    $infoReturn['idVideo'] = $idVideo;
    return $infoReturn;
}

function bc_tags($tags, $implode = false)
{
    $return = array();
    if (count($tags) > 0) {
        if ($implode) {
            $i = 0;
            foreach ($tags as $key => $value) {
                if ($key !== $i) {
                    $return[] = $key . '=' . $value;
                } else {
                    $return[] = $value;
                }
                $i++;
            }
        } else {
            foreach ($tags as $tag) {
                if (strpos($tag, '=') === false) {
                    $return[] = $tag;
                } else {
                    $group = explode('=', $tag);
                    $key = trim($group[0]);
                    $value = trim($group[1]);

                    if (!isset($return[$key])) {
                        $return[$key] = $value;
                    } else {
                        if (is_array($return[$key])) {
                            $return[$key][] = $value;
                        } else {
                            $return[$key] = array($return[$key], $value);
                        }
                    }
                }
            }
        }
    }
    return $return;
}

function getAnalyticUniqueVideoBC($videoID)
{
    $url = '';
    $tags = [];

    $showEnv = get_option('show_environment', '');
    //var_dump($showEnv);
    if ($showEnv == 'PRO') {
        $bc = new BrightCoveHelper($tags, $url, 'prod');
    } else {
        $bc = new BrightCoveHelper($tags, $url, 'dts');
    }

    //$bc = new BrightCoveHelper($tags, $url, 'dts');
    $bc->setHost(get_bloginfo('wpurl'));
    $analytics = $bc->getAnalyticsBC($videoID, 1);

    if ((isset($analytics['items'][0]['video_view']) && $analytics['items'][0]['video_view'] == 0) || !isset($analytics['items'][0])) {
        $bc = new BrightCoveHelper($tags, $url, 'prod');
        $bc->setHost(get_bloginfo('wpurl'));
        $analytics = $bc->getAnalyticsBC($videoID, 1);
    }

    return $analytics;
}

function getAnalyticsBC($videoID, $limit = 10)
{
    $url = '';
    $tags = [];

    $showEnv = get_option('show_environment', '');
    //var_dump($showEnv);
    if ($showEnv == 'PRO') {
        $bc = new BrightCoveHelper($tags, $url, 'prod');
    } else {
        $bc = new BrightCoveHelper($tags, $url, 'dts');
    }

    //$bc = new BrightCoveHelper($tags, $url, 'prod');
    $bc->setHost(get_bloginfo('wpurl'));

    return $bc->getAnalyticsBC($videoID, $limit);
}

function updateVideo($videoID, $state)
{
    $url = '';
    $tags = [];
    $showEnv = get_option('show_environment', '');
    //var_dump($showEnv);
    if ($showEnv == 'PRO') {
        $bc = new BrightCoveHelper($tags, $url, 'prod');
    } else {
        $bc = new BrightCoveHelper($tags, $url, 'dts');
    }

    //$bc = new BrightCoveHelper($tags, $url, 'dts');
    $bc->setHost(get_bloginfo('wpurl'));

    return $bc->updateVideo($videoID, $state);
}

function manageHCModelo($postId, $candidatoId, $active)
{
    $concursoId = false;
    if (!empty(get_option('show_id_concurso_hc'))) {
        $concursoId = get_option('show_id_concurso_hc');
    }

    $arrayInfoCategories = false;
    if (!empty(get_option('show_hc_categories'))) {
        $strInfoCategories = get_option('show_hc_categories');
        $arrayInfoCategories = json_decode(htmlspecialchars_decode($strInfoCategories), true);
    }

    $postType = get_post_type($postId);
    $categoryId = false;
    if (!empty($postType)) {
        $categoryId = $arrayInfoCategories[$postType];
    }

    if ((empty($concursoId)) || (empty($categoryId))) {
        $params = false;
    } else {
        $tituloPost = get_the_title($postId);
        $tags = '';
        $valuesGeneros = CFS()->get('genero', $postId);
        if (!empty($valuesGeneros)) {
            foreach ($valuesGeneros as $itemGenero) {
                $tags .= $itemGenero . ',';
            }
            $tags = substr($tags, 0, -1);
        }

        if ($candidatoId == false) {
            $params = [
                "candidateid" => null,
                "contestid" => $concursoId,
                "categoryid" =>  $categoryId,
                "externaluid" =>  $tituloPost . ' (' . $postType . ')',
                "name" => $tituloPost,
                "tags" => $tags
            ];
        } else {
            $params = [
                "candidateid" => $candidatoId,
                "contestid" => $concursoId,
                "categoryid" =>  $categoryId,
                "externaluid" =>  $tituloPost . ' (' . $postType . ')',
                "name" => $tituloPost,
                "tags" => $tags,
                "active" => $active
            ];
        }
    }

    $info['method'] = 'POST';
    $info['params'] = $params;

    $endPoint = 'concurso/savequestion/json';
    $response = createOrUpdateConcurso($endPoint, $info);
    return $response;
}

function enviarMailAutorSeleccionado($postId)
{
    $responseMail = false;
    $emailContacto = get_post_meta($postId, 'email_contacto', '');
    $slug = get_post_field('post_name', $postId);
    $domainWp = get_option('fibabc_url_edition', '');
    $postType = get_post_type($postId);
    switch ($postType) {
        case 'cortometrajes':
            $postTypeLabel = 'Cortometraje';
            $postTypeSlug = 'cortos';
            break;
        case '-60seg':
            $postTypeLabel = '60segundos';
            $postTypeSlug = '60seg';
            break;
        case 'i-cortos':
            $postTypeLabel = 'i-Corto';
            $postTypeSlug = 'i-cortos';
            break;
        default:
            $postTypeLabel = '';
            $postTypeSlug = '';
    }
    $urlVideoSlug = $domainWp . '/' . $postTypeSlug . '/' . $slug;
    if (!empty($emailContacto) && !empty($postTypeLabel)) {
        $subject = '¡Enhorabuena! FIBABC ha seleccionado tu ' . $postTypeLabel;
        $textoSeleccionado = 'Tu ' . $postTypeLabel . ' ha sido seleccionado. Te recordamos que las votaciones online están abiertas hasta las 12h de la mañana (hora española) del día 26 de noviembre. Puedes acceder directamente a la página de tu 60segundos haciendo click <a title="FIBABC - Festival Iberoamericano de cortometrajes ABC" href="' . $urlVideoSlug . '" target="_blank">aquí</a>.';
        $htmlFibabc = '
          <head>
            <meta name="ROBOTS" content="NOINDEX, NOFOLLOW">
            <meta name="referrer" content="no-referrer">
            <meta name="viewport" content="width=device-width">
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <title>' . $subject . '</title>
            <style>
                @import url(http://fonts.googleapis.com/css?family=Roboto);
                /* The rest of your CSS here */
                p{margin:0;padding: 0}
                </style>
          </head>
          <!--[if (gte mso 9)|(IE)]><table border="0"  cellpadding="0" cellspacing="0" width="600" align="center"><tr><td><![endif]-->
          <body>
            <table width="100%" style=" max-width: 600px;height: 7px;background:#E3001B;text-align:center;" align="center" border="0"
              cellpadding="0" cellspacing="0">
              <tbody>
                <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                </tr>
              </tbody>
            </table>
            <table width="100%" style="max-width: 600px; background-color:#fff;padding-top: 40px;" align="center" border="0" cellpadding="0"
              cellspacing="0">
              <tbody>
                <tr style="border-spacing: 0; border-collapse: collapse; padding: 0;">
                  <td align="center">
                      <a  href="https://fibabc.abc.es/"><img alt="" src="https://vocento.emsecure.net/images//logo-FIBABC2020.png" style="width: 100%;max-width: 320px;display: block " height="auto" /></a>
                  </td>
                </tr>
              </tbody>
            </table>
            <table width="100%" style="max-width: 600px;background:#fff; padding-top: 30px;" align="center" border="0"
              cellpadding="0" cellspacing="0">
              <tbody>
                <tr>
                  <td align="center" style="padding: 0 40px;">
                    <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #E3001B; ">
                      <tbody>
                        <tr>
                          <td width="100%" align="center">
                            <table cellpadding="0" cellspacing="0" border="0" style="background-color:#fff">
                              <tbody>
                                <tr border="0" cellpadding="0" cellspacing="0">
                                  <td align="center" style="font-size: 14px;  color: #E3001B;font-family:Roboto, Arial, Helvetica, sans-serif;padding-top: 27px;">
                                    <strong>¡ENHORABUENA!</strong>
                                  </td>
                                </tr>
                                <tr border="0" cellpadding="0" cellspacing="0">
                                  <td align="center" style="font-size: 13px;font-family:Roboto, Arial, Helvetica, sans-serif;padding: 3px 30px 24px 30px;">
                                    <strong>' . $textoSeleccionado . '</strong>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
            <table width="600px" style="max-width: 600px; width:100%; background-color:#fff ;" align="center" border="0" cellpadding="0"
            cellspacing="0">
            <tbody>
              <tr border="0" cellpadding="0" cellspacing="0" aling="center">
                <td>
                  <table width="300px" style="max-width: 300px;  background-color:#fff ;" align="center" border="0" cellpadding="0" cellspacing="0">
                    <tr border="0" cellpadding="0" cellspacing="0" aling="center">
                      <tr border="0" cellpadding="0" cellspacing="0" aling="center">
                        <td width="35px" style="padding:0 10px" align="right">
                          <a href="http://www.facebook.com/FIBABC-105898539464339/">
                            <img width="35px" height="35px" src="http://vocento.emsecure.net/images/FIBABC-2019/facebook.png" alt="app-store"
                              style="border: 0; max-width:35px; text-align:center; width:100%;">
                          </a>
                        </td>
                        <td width="44px" style="padding:0 10px;" align="center">
                          <a href="https://www.instagram.com/fibabc/">
                            <img width="35px" height="35px" src="http://vocento.emsecure.net/images/FIBABC-2019/instagram.png" alt="app-store"
                              style="border: 0; max-width:35px; text-align:center; width:100%;">
                          </a>
                        </td>
                        <td width="35px" style="padding:0 10px;" align="left">
                          <a href="http://twitter.com/fibabc_es">
                            <img width="35px" height="35px" src="http://vocento.emsecure.net/images/FIBABC-2019/twitter.png" alt="app-store"
                              style="border: 0; max-width:35px; text-align:center; width:100%;">
                          </a>
                        </td>
                      </tr>
                  </table>
                </td>  
                </tr>
            </tbody>
          </table>
            <table width="100%" style="max-width: 600px; background-color:#fff" align="center" border="0" cellpadding="0"
            cellspacing="0">
            <tbody>
              <tr border="0" cellpadding="0" cellspacing="0">
                <td align="center" style="line-height: 21px;color: #000;font-family:Roboto, Arial, Helvetica, sans-serif;background:#fff;padding: 0px; border: 1px solid black;">
                  <a href="https://fibabc.abc.es/"><img alt="" src="https://vocento.emsecure.net/images//email_footer_fiabc2020.jpg" style="width: 100%;max-width: 600px;height: auto;display: block; margin: 0 auto; padding: 0 "/></a>
                </td>
              </tr>
            </tbody>
            </table>
            <table width="100%" style="max-width: 600px;background-color: #fff;padding-top: 13px" align="center" border="0" cellpadding="0"
              cellspacing="0">
              <tbody>
                <tr border="0" cellpadding="0" cellspacing="0">
                  <td align="center" style="font-size: 14px;  color: #E3001B;font-family:Roboto, Arial, Helvetica, sans-serif;padding-top: 5px;">
                    <strong>
                <tr border="0" cellpadding="0" cellspacing="0">
                  <td align="center" style="font-size: 10px;font-family:Roboto, Arial, Helvetica, sans-serif;">
                      Copyright © DIARIO ABC, S.L
                  </td>   
                </tr>
              </tbody>
            </table>
            <table width="100%" style="max-width: 600px;background-color: #fff;padding-top: 33px" align="center" border="0" cellpadding="0"
            cellspacing="0">
            <tbody>
              <tr border="0" cellpadding="0" cellspacing="0">
                <td align="center" style="font-size: 14px;  color: #E3001B;font-family:Roboto, Arial, Helvetica, sans-serif;padding-top: 5px;">
                  <strong>
              <tr border="0" cellpadding="0" cellspacing="0">
                 <td align="left" style="color: #798691;font-size: 10px;font-family:Roboto, Arial, Helvetica, sans-serif;padding: 0 50px 22px 50px">
                  Te recordamos que los responsables del tratamiento de los datos personales facilitados al inscribir tu trabajo son DIARIO ABC, S.L. y Comeresa Prensa, S.L.U., quienes los tratarán con la finalidad de prestarte los servicios solicitados en virtud de la relación contractual, gestionando tu participación en el Festival y manteniéndote informado por vía electrónica de todo lo relacionado con él. Tus datos no serán cedidos a terceros, salvo obligación legal. Tienes derecho, entre otros, a acceder, rectificar y suprimir tus datos. Para más información, consulta nuestra <a href="https://www.vocento.com/politica-privacidad" style="color: black">Política de Privacidad.</a>
                </br></br>
                  Si no deseas recibir información por vía electrónica sobre futuras ediciones del FIBABC, recuerda que puedes enviarnos un correo electrónico indicándonoslo a esta <a href="mailto:fibabc@abc.es" style="color: black">dirección</a>
                </td>
              </tr>
            </tbody>
          </table>
          </body>
          <!--[if (gte mso 9)|(IE)]></td></tr></table><![endif]-->';
        $mailHeaders = array(
            'From: FIBABC <fibabc@abc.es>',
            'Content-Type: text/html; charset=UTF-8'
        );
        $responseMail = wp_mail(
            $emailContacto,
            $subject,
            $htmlFibabc,
            $mailHeaders
        );
    }
    return $responseMail;
}

function createOrUpdateConcurso($endPoint, $info)
{
    if ((!empty($endPoint)) && (!empty($info))) {
        if (!empty($info['params'])) {
            $parameters = json_encode($info['params']);
            $method = $info['method'];

            $hc = new HConcursosHelper();
            $returnValue = $hc->callHC($endPoint, $method, $parameters);
        } else {
            $returnValue = false;
        }
    } else {
        $returnValue = false;
    }
    return $returnValue;
}

function array_sort_by_column(&$arr, $col, $dir = SORT_DESC)
{
    $sort_col = array();
    foreach ($arr as $key => $row) {
        $sort_col[$key] = $row[$col];
    }
    array_multisort($sort_col, $dir, $arr);
}


function getMasVotados($postTypeName)
{
    $returnValue = false;
    if ((isset($postTypeName)) && (!empty($postTypeName))) {
        $hc = new HConcursosHelper();
        $returnValue = $hc->getHCMasVotados($postTypeName);

        //echo '<!--DUMP_INFO-INICIO:';
        //var_dump($returnValue[0]['options']);

        $sortedArrByRankOptions = $returnValue[0]['options'];

        foreach ($sortedArrByRankOptions as $subKey => $subArray) {
            if ($subArray['active'] == false) {
                unset($sortedArrByRankOptions[$subKey]);
            }
        }

        array_sort_by_column($sortedArrByRankOptions, 'rank_summatory');

        //var_dump($sortedArrByRankOptions);

        $returnValue[0]['options'] = $sortedArrByRankOptions;
        //echo ' DUMP_INFO-FIN-->';
        //exit;
    }
    return $returnValue;
}

function getMasValorados($postTypeName)
{
    $returnValue = false;
    if ((isset($postTypeName)) && (!empty($postTypeName))) {
        $hc = new HConcursosHelper();
        $returnValue = $hc->getHCMasVotados($postTypeName);

        //echo '<!--DUMP_INFO-INICIO:';
        //var_dump($returnValue[0]['options']);

        $sortedArrByRankOptions = $returnValue[0]['options'];

        foreach ($sortedArrByRankOptions as $subKey => $subArray) {
            if ($subArray['active'] == false) {
                unset($sortedArrByRankOptions[$subKey]);
            }
        }

        array_sort_by_column($sortedArrByRankOptions, 'media_votes');

        //var_dump($sortedArrByRankOptions);

        $returnValue[0]['options'] = $sortedArrByRankOptions;
        //echo ' DUMP_INFO-FIN-->';
        //exit;
    }
    return $returnValue;
}

function getAllMasVotados()
{
    $hc = new HConcursosHelper();

    //Recogemos los más votados y ordenamos por votacion (en esa llamada tenemos ambos datos: votos y valoraciones)
    $returnValue = $hc->getAllHCMasVotados();

    if ($returnValue) {
        $arrayAllResults = array();
        foreach ($returnValue as $categoryVideos) {
            $arrayAllResults = array_merge($arrayAllResults, $categoryVideos['options']);
        }

        //echo '<!--DUMP_INFO-INICIO-getAllHCMasVotados:';

        array_sort_by_column($arrayAllResults, 'rank_summatory');

        foreach ($arrayAllResults as $subKey => $subArray) {
            if ($subArray['active'] == false) {
                unset($arrayAllResults[$subKey]);
            }
        }

        //var_dump($arrayAllResults);

        //echo ' DUMP_INFO-FIN-getAllHCMasVotados -->';

        if (count($arrayAllResults) > 0) {
            $returnValue = array();
            $returnValue[0]['options'] = $arrayAllResults;
        } else {
            $returnValue = false;
        }
        //exit;
    }
    return $returnValue;
}

function getAllMasValorados()
{
    $hc = new HConcursosHelper();

    //Recogemos los más votados y ordenamos por votacion (en esa llamada tenemos ambos datos: votos y valoraciones)
    $returnValue = $hc->getAllHCMasVotados();

    if ($returnValue) {
        $arrayAllResults = array();
        foreach ($returnValue as $categoryVideos) {
            $arrayAllResults = array_merge($arrayAllResults, $categoryVideos['options']);
        }

        //echo '<!--DUMP_INFO-INICIO-getAllHCMasValorados:';

        array_sort_by_column($arrayAllResults, 'media_votes');

        foreach ($arrayAllResults as $subKey => $subArray) {
            if ($subArray['active'] == false) {
                unset($arrayAllResults[$subKey]);
            }
        }

        //var_dump($arrayAllResults);

        //echo ' DUMP_INFO-FIN-getAllHCMasValorados -->';

        if (count($arrayAllResults) > 0) {
            $returnValue = array();
            $returnValue[0]['options'] = $arrayAllResults;
        } else {
            $returnValue = false;
        }
        //exit;
    }
    return $returnValue;
}

function printStarsValorados($numberStars)
{
    $starStrTag = '';
    if (isset($numberStars)) {
        $minStarsNumber = 0;
        $maxStarsNumber = 5;
        $starStr = '<i class="td-icon-star"></i>';
        $starStrEmpty = '<i class="td-icon-star-empty"></i>';

        if ($numberStars == 0) {
            for ($i = $minStarsNumber; $i < $maxStarsNumber; $i++) {
                $starStrTag .= $starStrEmpty;
            }
        } else {
            //estrellas negras tantas como sea la valoracion (desde 0 hasta $numberStars)
            for ($i = $minStarsNumber; $i < $numberStars; $i++) {
                $starStrTag .= $starStr;
            }
            //estrellas blancas (desde $numberStars hasta $maxStarsNumber)
            for ($i = $numberStars; $i < $maxStarsNumber; $i++) {
                $starStrTag .= $starStrEmpty;
            }
        }
    }
    return $starStrTag;
}

//Envio de customer service id de gigya para forms de votaciones de videos
function createCSGigyaInput($idGigyaInput)
{
    $htmlInput = '';
    $printSR = false;
    if (!empty($idGigyaInput)) {
        switch ($idGigyaInput) {
            case 'votacionCS_gigyaID':
                $valueInputCS = get_option('show_votacionCS', '');
                $valueInputSR = get_option('show_serviceReference', ''); //serviceReference_gigyaID
                $printSR = true;
                break;

            case 'inscripcionCS_gigyaID':
                $valueInputCS = get_option('show_inscripcionCS', '');
                break;
        }
        $htmlInput .= '<input id="' . $idGigyaInput . '" type="hidden" value="' . $valueInputCS . '" />';
        if ($printSR) {
            $htmlInput .= '<input id="votacionSR_gigyaID" type="hidden" value="' . $valueInputSR . '" />';
        }
    }
    return $htmlInput;
}


//* Mover javascripts al footer
//function scripts_footer() {
//    remove_action('wp_head', 'wp_print_scripts');
//    remove_action('wp_head', 'wp_print_head_scripts', 9);
//    remove_action('wp_head', 'wp_enqueue_scripts', 1);
//
//    add_action('wp_footer', 'wp_print_scripts', 5);
//    add_action('wp_footer', 'wp_enqueue_scripts', 5);
//    add_action('wp_footer', 'wp_print_head_scripts', 5);
//}
//add_action( 'wp_enqueue_scripts', 'scripts_footer' );


// GESTIÓN DE SCRIPTS QUE DEPENDEN DE JQUERY
// Voonto carga jquery y por eso hay que eliminar la carga de jquery por defecto por parte de wordpress,
// ya que algunos plugins tienen dependencia de jquery.

// Para no modificar el código de los plugins, se desactiva la carga de jquery por defecto.
// En su lugar, se genera un jquery "vacio" para que los plugins que tienen dependencia se carguen igualmente

//if (!is_admin()) add_action("wp_enqueue_scripts", "fibabc_jquery_re_register", 10);
//function fibabc_jquery_re_register()
//{
//    wp_deregister_script('jquery');
//    wp_register_script( 'jquery', get_stylesheet_directory_uri() . '/js/vacio.js');
//    wp_enqueue_script( 'jquery' );
//}

// La carga de JQuery por Voonto obliga a mover los scripts al pie
// Se utiliza el plugin Scripts-To-Footer
// y los que tienen dependencia directa se deben cargar en un Voonto.ready
// Algunos scripts se quedan en el header (Chart.js). Para ello se utiliza el filtro stf_exclude_scripts del plugin

//add_filter( 'stf_exclude_scripts', 'conservar_scripts_header', 10, 1 );
//function conservar_scripts_header( $scripts ) {
//    $scripts[] = 'chart-js';
//    return $scripts;
//}



// Fin Integración Cabecera y Pie de Vocento
/////////////////////////////////////////////


/* permitir subir archivos con extensión svg*/
add_filter('upload_mimes', 'custom_upload_mimes');
function custom_upload_mimes($existing_mimes = array())
{
    // Add the file extension to the array
    $existing_mimes['svg'] = 'image/svg+xml';
    $existing_mimes['svgz'] = 'image/svg+xml';
    return $existing_mimes;
}

// Custom CF7 loading image
//add_filter('wpcf7_ajax_loader', 'my_wpcf7_ajax_loader');
//function my_wpcf7_ajax_loader () {
//    //return  get_bloginfo('stylesheet_directory') . '/images/ajax-loader.gif';
//
//    $imgUrlLoadingSpinnerForm = getImageByAttachmentId(1546); //loading-spinner.gif
//    $urlLoadingForm = get_site_url() . '/' .  $imgUrlLoadingSpinnerForm;
//    return $urlLoadingForm;
//}


/* Admin Init */

add_filter('admin_init', 'show_service_reference_register_fields');
function show_service_reference_register_fields()
{
    register_setting(
        'general',
        'show_serviceReference',
        'esc_attr'
    );
    add_settings_field(
        'show_serviceReference',
        '<label for="show_inscripcionCS">' . __('Service Reference de Gigya para votaciones', 'show_serviceReference') . '</label>',
        'mostrar_serviceReference_general',
        'general'
    );
}
function mostrar_serviceReference_general()
{
    $showServiceReference = get_option('show_serviceReference', '');
    echo '<input id="show_serviceReference" style="width: 120px;" type="text" name="show_serviceReference" value="' . $showServiceReference . '" />';
}

add_filter('admin_init', 'show_inscripcionCS_register_fields');
function show_inscripcionCS_register_fields()
{
    register_setting(
        'general',
        'show_inscripcionCS',
        'esc_attr'
    );
    add_settings_field(
        'show_inscripcionCS',
        '<label for="show_inscripcionCS">' . __('ID del Customer Service de Gigya para inscripciones', 'show_inscripcionCS') . '</label>',
        'mostrar_inscripcionCS_general',
        'general'
    );
}
function mostrar_inscripcionCS_general()
{
    $showInscripcionCS = get_option('show_inscripcionCS', '');
    echo '<input id="show_inscripcionCS" style="width: 120px;" type="text" name="show_inscripcionCS" value="' . $showInscripcionCS . '" />';
}


add_filter('admin_init', 'show_votacionCS_register_fields');
function show_votacionCS_register_fields()
{
    register_setting(
        'general',
        'show_votacionCS',
        'esc_attr'
    );
    add_settings_field(
        'show_votacionCS',
        '<label for="show_votacionCS">' . __('ID del Customer Service de Gigya para votaciones', 'show_votacionCS') . '</label>',
        'mostrar_votacionCS_general',
        'general'
    );
}
function mostrar_votacionCS_general()
{
    $showVotacionCS  = get_option('show_votacionCS', '');
    echo '<input id="show_votacionCS" style="width: 120px;" type="text" name="show_votacionCS" value="' . $showVotacionCS . '" />';
}

add_filter('admin_init', 'show_environment_register_fields');
function show_environment_register_fields()
{
    register_setting(
        'general',
        'show_environment',
        'esc_attr'
    );
    add_settings_field(
        'show_environment',
        '<label for="show_environment">' . __('Entorno:', 'show_environment') . '</label>',
        'mostrar_environment_general',
        'general'
    );
}
function mostrar_environment_general()
{
    $showEnv = get_option('show_environment', '');
    echo '<input id="show_environment" style="width: 120px;" type="text" name="show_environment" value="' . $showEnv . '" />';
}

add_filter('admin_init', 'show_copa_register_fields');
function show_copa_register_fields()
{
    register_setting(
        'general',
        'show_copa',
        'esc_attr'
    );
    add_settings_field(
        'show_copa',
        '<label for="show_copa">' . __('Mostrar copa en detalle de un vídeo (Si un vídeo supera esta cantidad se muestra la copa junto a las visualizaciones)', 'show_copa') . '</label>',
        'mostrar_copa_general',
        'general'
    );
}
function mostrar_copa_general()
{
    $showCopa = get_option('show_copa', '');
    echo '<input id="show_copa" style="width: 120px;" type="text" name="show_copa" value="' . $showCopa . '" />';
}


add_filter('admin_init', 'show_hc_categories_register_fields');
function show_hc_categories_register_fields()
{
    register_setting(
        'general',
        'show_hc_categories',
        'esc_attr'
    );
    add_settings_field(
        'show_hc_categories',
        '<label for="show_hc_categories">' . __('Categorías en HC', 'show_hc_categories') . '</label>',
        'mostrar_hc_categories',
        'general'
    );
}
function mostrar_hc_categories()
{
    $hcCategories = get_option('show_hc_categories', '');
    echo '<textarea id="show_hc_categories" style="width: 200px;height: 100px;" name="show_hc_categories">' . $hcCategories . '</textarea>';
}


add_filter('admin_init', 'contact_form_api_settings_register_fields');
function contact_form_api_settings_register_fields()
{
    register_setting(
        'general',
        'contact_form_api_settings',
        'esc_attr'
    );
    add_settings_field(
        'contact_form_api_settings',
        '<label for="contact_form_api_settings">' . __('Url de la variable WPCF7', 'contact_form_api_settings') . '</label>',
        'mostrar_contact_form_api_settings',
        'general'
    );
}
function mostrar_contact_form_api_settings()
{
    $wpcf7ApiUrl = get_option('contact_form_api_settings', '');
    echo '<input id="contact_form_api_settings" style="width: 120px;" type="text" name="contact_form_api_settings" value="' . $wpcf7ApiUrl . '" />';
}

add_filter('admin_init', 'fibabc_url_edition_register_fields');
function fibabc_url_edition_register_fields()
{
    register_setting(
        'general',
        'fibabc_url_edition',
        'esc_attr'
    );
    add_settings_field(
        'fibabc_url_edition',
        '<label for="fibabc_url_edition">' . __('URL de esta edición (URL del frontal)', 'fibabc_url_edition') . '</label>',
        'mostrar_fibabc_url_edition',
        'general'
    );
}
function mostrar_fibabc_url_edition()
{
    $fibabcUrlEdition = get_option('fibabc_url_edition', '');
    echo '<input id="fibabc_url_edition" style="width: 120px;" type="text" name="fibabc_url_edition" value="' . $fibabcUrlEdition . '" />';
}
/* Admin Array BLOQUES Finalistas */
//add_filter('admin_init', 'show_finalistas_register_fields');
//function show_finalistas_register_fields() {
//    register_setting(
//        'general',
//        'show_finalistas_tipos_array',
//        'esc_attr'
//    );
//    add_settings_field(
//        'show_finalistas_tipos_array',
//        '<label for="show_finalistas_tipos_array">'.__('Orden para el display de bloques en Widget de Finalistas' , 'show_finalistas_tipos_array').'</label>' ,
//        'mostrar_finalistas_general',
//        'general'
//    );
//}
//function mostrar_finalistas_general() {
//    $showFinalistasArray = get_option( 'show_finalistas_tipos_array', '');
//    echo '<textarea id="show_finalistas_tipos_array" name="show_finalistas_tipos_array" style="width: 500px;height: 125px;" >' . $showFinalistasArray . '</textarea>';
//}


/* Admin Array BLOQUES Palmarés */
//add_filter('admin_init', 'show_palmares_register_fields');
//function show_palmares_register_fields() {
//    register_setting(
//        'general',
//        'show_palmares_tipos_array',
//        'esc_attr'
//    );
//    add_settings_field(
//        'show_palmares_tipos_array',
//        '<label for="show_palmares_tipos_array">'.__('Orden para el display de bloques en Widget de Palmarés' , 'show_palmares_tipos_array').'</label>' ,
//        'mostrar_palmares_general',
//        'general'
//    );
//}
//function mostrar_palmares_general() {
//    $showPalmaresArray = get_option( 'show_palmares_tipos_array', '');
//    echo '<textarea id="show_palmares_tipos_array" name="show_palmares_tipos_array" style="width: 500px;height: 125px;" >' . $showPalmaresArray . '</textarea>';
//}

add_action('add_meta_boxes', 'metabox_palmares');
function metabox_palmares()
{
    add_meta_box(
        'meta-box-pf-palmares',
        '(PALMARÉS) Ordenación del elemento en los tipos de concurso en los que participa:',
        'metabox_palmares_cb',
        'palmares',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'metabox_palmares_finalistas');
function metabox_palmares_finalistas()
{
    add_meta_box(
        'meta-box-pf',
        '(FINALISTAS) Ordenación del elemento en los tipos de concurso en los que participa:',
        'metabox_palmares_finalistas_cb',
        'palmares',
        'normal',
        'high'
    );
}


function metabox_palmares_cb($post)
{
    $values = get_post_custom($post->ID);

    //    echo '<!-- post_values_postid_' . $post->ID . ':';
    //    var_dump($values);
    //    echo ' -->';

    wp_nonce_field('fibabc_meta_box_nonce', 'meta_box_nonce');
    $titulos_premio = CFS()->get_field_info('titulo_premios_obtenidos');

    if (!empty($titulos_premio)) {
        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            if (isset($values['palmares-metabox-' . $premioKey])) {
                $text = esc_attr($values['palmares-metabox-' . $premioKey][0]);
                $strLabel = '<label for="palmares-metabox-' . $premioKey . '"><strong style="text-decoration: underline;">Orden en "' . $premioValue . '"</strong></label>';
            } else {
                $text = '';
                $strLabel = '<label for="palmares-metabox-' . $premioKey . '">Orden en "' . $premioValue . '"</label>';
            } ?>
            <p>
                <?php echo $strLabel; ?>
                <input type="text" name="palmares-metabox-<?php echo $premioKey; ?>" id="palmares-metabox-<?php echo $premioKey; ?>" value="<?php echo $text; ?>" />
            </p>
        <?php
        }
    }
}

function metabox_palmares_finalistas_cb($post)
{
    $values = get_post_custom($post->ID);

    //    echo '<!-- post_values_postid_' . $post->ID . ':';
    //    var_dump($values);
    //    echo ' -->';

    wp_nonce_field('fibabc_meta_box_nonce', 'meta_box_nonce');
    $titulos_premio = CFS()->get_field_info('titulo_del_premio_combo');

    if (!empty($titulos_premio)) {
        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            if (isset($values['finalistas-metabox-' . $premioKey])) {
                $text = esc_attr($values['finalistas-metabox-' . $premioKey][0]);
                $strLabel = '<label for="finalistas-metabox-' . $premioKey . '"><strong style="text-decoration: underline;">Orden en "' . $premioValue . '"</strong></label>';
            } else {
                $text = '';
                $strLabel = '<label for="finalistas-metabox-' . $premioKey . '">Orden en "' . $premioValue . '"</label>';
            } ?>
            <p>
                <?php echo $strLabel; ?>
                <input type="text" name="finalistas-metabox-<?php echo $premioKey; ?>" id="finalistas-metabox-<?php echo $premioKey; ?>" value="<?php echo $text; ?>" />
            </p>
        <?php
        }
    }
}


add_action('save_post', 'metabox_palmares_save');
function metabox_palmares_save($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['meta_box_nonce']) || !wp_verify_nonce($_POST['meta_box_nonce'], 'fibabc_meta_box_nonce')) {
        return;
    }

    if (!current_user_can('edit_post')) {
        return;
    }

    $allowed = array(
        'a' => array( // on allow a tags
            'href' => array() // and those anchors can only have href attribute
        )
    );

    $titulos_premio = CFS()->get_field_info('titulo_premios_obtenidos');
    if (!empty($titulos_premio)) {
        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            //echo 'borrariamos palmares-metabox-' . $premioKey . '<br/>';
            delete_post_meta($post_id, 'palmares-metabox-' . $premioKey);
        }

        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            if (isset($_POST['palmares-metabox-' . $premioKey])) {
                //echo 'almacenariamos palmares-metabox-' . $premioKey . ' con el valor ' . $_POST['palmares-metabox-' . $premioKey] . '<br/>';
                update_post_meta($post_id, 'palmares-metabox-' . $premioKey, wp_kses($_POST['palmares-metabox-' . $premioKey], $allowed));
                //update_post_meta($post_id, 'palmares-metabox-' . $premioKey, wp_kses($_POST['palmares-metabox-' . $premioKey], array()));
            }
        }
    }
    //exit;
    return true;
}


add_action('save_post', 'metabox_palmares_finalistas_save');
function metabox_palmares_finalistas_save($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['meta_box_nonce']) || !wp_verify_nonce($_POST['meta_box_nonce'], 'fibabc_meta_box_nonce')) {
        return;
    }

    if (!current_user_can('edit_post')) {
        return;
    }

    $allowed = array(
        'a' => array( // on allow a tags
            'href' => array() // and those anchors can only have href attribute
        )
    );

    $titulos_premio = CFS()->get_field_info('titulo_del_premio_combo');
    if (!empty($titulos_premio)) {
        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            //echo 'borrariamos finalistas-metabox-' . $premioKey . '<br/>';
            delete_post_meta($post_id, 'finalistas-metabox-' . $premioKey);
        }

        foreach ($titulos_premio['options']['choices'] as $premioKey => $premioValue) {
            if (isset($_POST['finalistas-metabox-' . $premioKey])) {
                //echo 'almacenariamos finalistas-metabox-' . $premioKey . ' con el valor ' . $_POST['finalistas-metabox-' . $premioKey] . '<br/>';
                update_post_meta($post_id, 'finalistas-metabox-' . $premioKey, wp_kses($_POST['finalistas-metabox-' . $premioKey], $allowed));
                //update_post_meta($post_id, 'finalistas-metabox-' . $premioKey, wp_kses($_POST['finalistas-metabox-' . $premioKey], array()));
            }
        }
    }
    return true;
}

/* Mensajes de validación (para post-type PALMARÉS- "Palmarés") success/error para la configuración de "Tipos de Concursos" y "Título del Premio" */
function metabox_palmares_admin_notice__error()
{
    global $post;
    $post_id = $post->ID;

    $mostrarEnPalmares = get_post_meta($post_id, 'es_ganador', true);

    if ((isset($_GET['post'])) && (get_post_type($post_id) == 'palmares') && ($mostrarEnPalmares != '0')) {
        $tipos_concursos_del_post =  get_post_meta($post_id, 'tipo_concurso_palmares', false);
        $titulos_premios_del_post = get_post_meta($post_id, 'titulo_premios_obtenidos', false);
        if ((count($tipos_concursos_del_post) == count($titulos_premios_del_post)) && (count($tipos_concursos_del_post) > 0) && (count($titulos_premios_del_post) > 0)) {
        ?>
            <div class="notice notice-success is-dismissible">
                <p>(PALMARÉS) La relación entre <strong>"Tipos de Concursos"</strong> y <strong>"Título del Premio"</strong> se ha establecido correctamente</p>
            </div>
        <?php
        } else { ?>
            <div class="notice notice-error is-dismissible">
                <p>(PALMARÉS) IMPORTANTE: Debe establecer correctamente la relación entre <strong>"Tipos de Concursos"</strong> y <strong>"Título del Premio"</strong></p>
            </div>
        <?php
        }
    }
}
add_action('admin_notices', 'metabox_palmares_admin_notice__error');


function videos_hc_admin_notice__error()
{
    global $post;
    $post_id = $post->ID;

    if ((isset($_GET['post'])) && ((get_post_type($post_id) == 'cortometrajes') || (get_post_type($post_id) == 'i-cortos') || (get_post_type($post_id) == '-60seg'))) {
        $candidatoId = get_post_meta($post_id, 'candidato_id', true);
        if (('publish' === get_post_status($post_id)) && (empty($candidatoId))) {
        ?>
            <div class="notice notice-error is-dismissible">
                <p>IMPORTANTE: Ocurrió un error dando de alta el vídeo en la Herramienta de Concursos</p>
            </div>
        <?php
        }
    }
}
add_action('admin_notices', 'videos_hc_admin_notice__error');

/* Mensajes de validación (para post-type PALMARÉS- "Finalistas") success/error para la configuración de "Tipos de Concursos" y "Título del Premio" */
function metabox_palmares_finalistas_admin_notice__error()
{
    global $post;
    $post_id = $post->ID;

    $mostrarEnFinalistas = get_post_meta($post_id, 'es_finalista', true);

    if ((isset($_GET['post'])) && (get_post_type($post_id) == 'palmares') && ($mostrarEnFinalistas != '0')) {
        $tipos_concursos_del_post =  get_post_meta($post_id, 'tipo_concurso_finalistas', false);
        $titulos_premios_del_post = get_post_meta($post_id, 'titulo_del_premio_combo', false);
        if ((count($tipos_concursos_del_post) == count($titulos_premios_del_post)) && (count($tipos_concursos_del_post) > 0) && (count($titulos_premios_del_post) > 0)) {
        ?>
            <div class="notice notice-success is-dismissible">
                <p>(FINALISTAS) La relación entre <strong>"Tipos de Concursos"</strong> y <strong>"Título del Premio"</strong> se ha establecido correctamente</p>
            </div>
        <?php
        } else { ?>
            <div class="notice notice-error is-dismissible">
                <p>(FINALISTAS) IMPORTANTE: Debe establecer correctamente la relación entre <strong>"Tipos de Concursos"</strong> y <strong>"Título del Premio"</strong></p>
            </div>
    <?php
        }
    }
}
add_action('admin_notices', 'metabox_palmares_finalistas_admin_notice__error');


/*
function videos_admin_notice__error() {
    global $post;
    $post_id = $post->ID;

    $status = get_post_status($post_id);
    $postTypeName = get_post_type($post_id);
    if( (isset($_GET['post'])) && (in_array($postTypeName, array('cortometrajes', 'i-cortos', '-60seg'))) ){

        $jsonHcResponse = getMasValorados($postTypeName);
        if($jsonHcResponse){

            $apiHcData = $jsonHcResponse[0]['options'];
            $candidatoId = get_post_meta($post_id, 'candidato_id', true);
            $key = array_search(intval($candidatoId), array_column($apiHcData, 'id'));

            switch ($status){
                case 'publish':

                    var_dump($candidatoId,$apiHcData[$key], $apiHcData[$key]['active']);

                    if( (!empty($candidatoId)) && (isset($apiHcData[$key])) && ($apiHcData[$key]['active']==true) ){
                        ?>
                        <div class="notice notice-success is-dismissible">
                            <p>Video añadido/actualizado correctamente en la <strong>"Herramienta de Concursos"</strong></p>
                        </div>
                        <?php
                    }else{
                        ?>
                        <div class="notice notice-error is-dismissible">
                            <p>¡ATENCIÓN! El video no se ha añadido/actualizado correctamente en la <strong>"Herramienta de Concursos"</strong></p>
                        </div>
                        <?php


                    }

                    break;

                case 'draft':

                    var_dump($candidatoId,$apiHcData[$key], $apiHcData[$key]['active']);

                    if( (!empty($candidatoId)) && (isset($apiHcData[$key])) && ($apiHcData[$key]['active']==false) ){
                        ?>
                        <div class="notice notice-success is-dismissible">
                            <p>Video desactivado correctamente en la <strong>"Herramienta de Concursos"</strong></p>
                        </div>
                        <?php
                    }else{

                        ?>
                        <div class="notice notice-error is-dismissible">
                            <p>¡ATENCIÓN! El video no se ha desactivado correctamente en la <strong>"Herramienta de Concursos"</strong></p>
                        </div>
                        <?php

                    }

                    break;
            }


        }
    }
    //exit;
}
add_action('admin_notices', 'videos_admin_notice__error');
*/



/* Admin Array BLOQUES Palmarés */
add_filter('admin_init', 'show_anio_certamen_register_fields');
function show_anio_certamen_register_fields()
{
    register_setting(
        'general',
        'show_anio_certamen',
        'esc_attr'
    );
    add_settings_field(
        'show_anio_certamen',
        '<label for="show_anio_certamen">' . __('Año del certamen en curso', 'show_anio_certamen') . '</label>',
        'show_anio_certamen',
        'general'
    );
}
function show_anio_certamen()
{
    $showAnioCertamen = get_option('show_anio_certamen', '');
    echo '<input id="show_anio_certamen" type="text" name="show_anio_certamen" style="width: 100px;" value="' . $showAnioCertamen . '" />';
}


add_filter('admin_init', 'show_id_concurso_hc_register_fields');
function show_id_concurso_hc_register_fields()
{
    register_setting(
        'general',
        'show_id_concurso_hc',
        'esc_attr'
    );
    add_settings_field(
        'show_id_concurso_hc',
        '<label for="show_id_concurso_hc">' . __('Identificador del Concurso en Herramienta de Concursos', 'show_id_concurso_hc') . '</label>',
        'show_id_concurso_hc',
        'general'
    );
}
function show_id_concurso_hc()
{
    $showIdConcurso = get_option('show_id_concurso_hc', '');
    echo '<input id="show_id_concurso_hc" type="text" name="show_id_concurso_hc" style="width: 100px;" value="' . $showIdConcurso . '" />';
}

add_filter('admin_init', 'show_url_concurso_hc_register_fields');
function show_url_concurso_hc_register_fields()
{
    register_setting(
        'general',
        'show_url_concurso_hc',
        'esc_attr'
    );
    add_settings_field(
        'show_url_concurso_hc',
        '<label for="show_url_concurso_hc">' . __('URL/Entorno del Concurso en Herramienta de Concursos', 'show_url_concurso_hc') . '</label>',
        'show_url_concurso_hc',
        'general'
    );
}
function show_url_concurso_hc()
{
    $showURLConcurso = get_option('show_url_concurso_hc', '');
    echo '<input id="show_url_concurso_hc" type="text" name="show_url_concurso_hc" style="width: 200px;" value="' . $showURLConcurso . '" />';
}


add_filter('admin_init', 'show_30_rank_congelado_register_fields');
function show_30_rank_congelado_register_fields()
{
    register_setting(
        'general',
        'show_30_rank_congelado',
        'esc_attr'
    );
    add_settings_field(
        'show_30_rank_congelado',
        '<label for="show_30_rank_congelado">' . __('Congelar ranking de 30 más vistos', 'show_30_rank_congelado') . '</label>',
        'show_30_rank_congelado',
        'general'
    );
}
function show_30_rank_congelado()
{
    $show30RankCongelado = get_option('show_30_rank_congelado', '');
    echo '<input id="show_30_rank_congelado" type="text" name="show_30_rank_congelado" style="width: 200px;" value="' . $show30RankCongelado . '" />';
}


/* ------ */
// SETUP CRON
add_action('wp', 'myplugin_schedule_cron');
function myplugin_schedule_cron()
{
    if (!wp_next_scheduled('myplugin_cron')) {
        wp_schedule_event(time(), 'customTime', 'myplugin_cron');
    }
}

// the CRON hook for firing function
add_action('myplugin_cron', 'wp_cron_fibabc_update_views_from_brightcove');
function wp_cron_fibabc_update_views_from_brightcove()
{
    $anioCertamenActual = get_option('show_anio_certamen');

    //wp_mail('afernandezg@ces.vocento.com', 'titulo' . $anioCertamenActual, 'mensaje');

    if (!empty($anioCertamenActual)) {

        //        echo 'cortometrajes-->';
        $bcViewsObjectCortos = new UpdateBCViewsField("cortometrajes", $anioCertamenActual);
        $bcViewsObjectCortos->updateBCViewsField();

        //        echo 'i-cortos-->';
        $bcViewsObjectICortos = new UpdateBCViewsField("i-cortos", $anioCertamenActual);
        $bcViewsObjectICortos->updateBCViewsField();

        //        echo '60seg-->';
        $bcViewsObject60Segs = new UpdateBCViewsField("-60seg", $anioCertamenActual);
        $bcViewsObject60Segs->updateBCViewsField();

        //        echo 'invitados-->';
        $bcViewsObjectFilmoteca = new UpdateBCViewsField("invitados", $anioCertamenActual);
        $bcViewsObjectFilmoteca->updateBCViewsField();

        return true;
    } else {
        return false;
    }
}
// the actual function


function wp_fibabc_cpt_noticias_pagination()
{
    add_rewrite_rule(
        'noticias/page/([0-9]+)/?$',
        'index.php?pagename=noticias&paged=$matches[1]',
        'top'
    );
}
add_action('init', 'wp_fibabc_cpt_noticias_pagination');

// CUSTOM TIME INTERVAL
add_filter('cron_schedules', 'myplugin_cron_add_intervals');
function myplugin_cron_add_intervals($schedules)
{
    $schedules['customTime'] = array(
        'interval' => 60,
        'display' => __('Every 60sec')
    );
    return $schedules;
}
/* ---- */



/*
if (!wp_next_scheduled('wp_cron_fibabc_update_views_from_brightcove')) {
    wp_schedule_event( time(), 300, 'wp_cron_fibabc_update_views_from_brightcove' ); //cada 5 minutos --> 60segundos * 5 = 300
}
add_action( 'wp_cron_fibabc_update_views_from_brightcove', 'wp_cron_fibabc_update_views_from_brightcove' );
*/




add_action('admin_menu', 'fibabc_admin_menu');
function fibabc_admin_menu()
{
    add_menu_page('FIBABC - Inscripciones', 'FIBABC - Inscripciones', 'manage_options', 'fibabc-admin-page', 'fibabc_admin_page', 'dashicons-awards', 5);
}
function fibabc_admin_page()
{
    ?>
    <div class="wrap">
        <h2>FIBABC - Inscripciones - Listado</h2>
        <?php
        $anioSelected = get_option('show_anio_certamen');
        $htmlCabeceraPie = '
        <tr>
            <td><div class="iconoTabla dashicons-before dashicons-admin-users"><br></div> Email</td>
            <td><div class="iconoTabla dashicons-before dashicons-admin-users"><br></div> Teléfono</td>
            <td><div class="iconoTabla dashicons-before dashicons-admin-users"><br></div> Nombre Usuario</td>
            <td><div class="iconoTabla dashicons-before dashicons-admin-media"><br></div> Vídeos Inscritos</td>
        </tr>';
        $args = array(
            'posts_per_page' => -1,
            'post_type' => array('cortometrajes', 'i-cortos', '-60seg'),
            'post_status' => array('publish', 'draft'),
            'meta_query' => array(
                'relation' => 'AND',
                array(
                    'key' => 'anio_concurso',
                    'value' => $anioSelected,
                    'compare' => '='
                ),
                array(
                    'key' => 'uid_gigya',
                    'value'   => array('', null),
                    'compare' => 'NOT IN'
                )
            )
        );
        $wp_query = new WP_Query($args);
        if ($wp_query->have_posts()) {
        ?>
            <style>
                .iconoTabla {
                    background: white;
                    width: 25px;
                    float: left;
                }

                table.listadoFibabc {
                    border-collapse: collapse;
                    width: 100%;
                    border: 1px solid #e5e5e5;
                    box-shadow: 0 1px 1px rgba(0, 0, 0, .04);
                }

                table.listadoFibabc>thead>tr>td {
                    background: white;
                    text-align: left;
                    padding: 10px;
                    color: #0073aa;
                    font-size: 15px;
                    border-bottom: 1px solid #e1e1e1;
                    border-top: none;
                }

                table.listadoFibabc>tfoot>tr>td {
                    background: white;
                    text-align: left;
                    padding: 10px;
                    color: #0073aa;
                    font-size: 15px;
                    border-top: 1px solid #e1e1e1;
                    border-bottom: none;
                }

                table.listadoFibabc>tbody>tr>td {
                    text-align: left;
                    padding-left: 12px;
                    font-size: 14px !important;
                    font-weight: 600;
                    color: #0073aa;
                }

                table.listadoFibabc>tbody>tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
            </style>
            <table class="listadoFibabc">
                <thead>
                    <?php echo $htmlCabeceraPie; ?>
                </thead>
                <tbody>
                    <?php
                    $usuariosPintados = array();
                    while ($wp_query->have_posts()) {
                        $wp_query->the_post();
                        $postId = get_the_ID();
                        $email_contacto = get_post_meta($postId, 'email_contacto', true);
                        if (empty($email_contacto)) {
                            $email_contacto = ' - ';
                        }
                        $telefono_contacto = get_post_meta($postId, 'telefono_contacto', true);
                        if (empty($telefono_contacto)) {
                            $telefono_contacto = ' - ';
                        }
                        $nombre_usuario = get_post_meta($postId, 'nombre_usuario', true);
                        if (empty($nombre_usuario)) {
                            $nombre_usuario = ' - ';
                        }
                        $uidGigya = get_post_meta($postId, 'uid_gigya', true);
                        if (!in_array($uidGigya, $usuariosPintados)) {
                            array_push($usuariosPintados, $uidGigya); ?>
                            <tr id="<?php echo $postId; ?>" data-gigya-id="<?php echo $uidGigya; ?>">
                                <td>
                                    <?php echo $email_contacto; ?>
                                </td>
                                <td>
                                    <?php echo $telefono_contacto; ?>
                                </td>
                                <td>
                                    <?php echo $nombre_usuario; ?>
                                </td>
                                <?php
                                $argsCortos = array(
                                    'posts_per_page' => -1,
                                    'post_type' => array('cortometrajes', 'i-cortos', '-60seg'),
                                    'post_status' => array('publish', 'draft'),
                                    'meta_query' => array(
                                        'relation' => 'AND',
                                        array(
                                            'key' => 'anio_concurso',
                                            'value' => $anioSelected,
                                            'compare' => '='
                                        ),
                                        array(
                                            'key' => 'uid_gigya',
                                            'value' => $uidGigya,
                                            'compare' => '='
                                        )
                                    )
                                );
                                $wp_query_cortos = new WP_Query($argsCortos);
                                if ($wp_query_cortos->have_posts()) {
                                    $videosPintados = array();
                                    $strList = '<ul>';
                                    while ($wp_query_cortos->have_posts()) {
                                        $wp_query_cortos->the_post();
                                        $videoId = get_the_ID();
                                        if (!in_array($videoId, $videosPintados)) {
                                            array_push($videosPintados, $videoId);
                                            $statusVideo = get_post_status($videoId);
                                            switch ($statusVideo) {
                                                case 'publish':
                                                    $strStatusVideo = 'PUBLICADO';
                                                    break;

                                                case 'draft':
                                                    $strStatusVideo = 'BORRADOR';
                                                    break;

                                                default:
                                                    $strStatusVideo = strtoupper($statusVideo);
                                                    break;
                                            }
                                            $tituloPost = get_the_title($videoId);
                                            $tipoPost = strtoupper(get_post_type($videoId));
                                            $strInfoVideo = ' (' . $tipoPost . ' - ' . $strStatusVideo . ')';

                                            $strList .= '
                                    <li>
                                        <a class="post-state-format post-format-icon post-format-video"></a>
                                        <a target="_blank" title="' . $strInfoVideo . '" href="post.php?post=' . $videoId . '&action=edit">' . $tituloPost . '</a> ' . $strInfoVideo . '
                                    </li>';
                                        }
                                    }
                                    wp_reset_postdata();
                                    $strList .= '</ul>';
                                } else {
                                    $strList = '<ul><li> - </li></ul>';
                                } ?>
                                <td>
                                    <?php echo $strList; ?>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    wp_reset_postdata(); ?>
                </tbody>
                <tfoot>
                    <?php echo $htmlCabeceraPie; ?>
                </tfoot>
            </table>
        <?php
        } ?>
    </div>
<?php
}


/* Disable search functionality - Las busquedas se hacen en /listados/ */
function fb_filter_query($query, $error = true)
{
    if (is_search() &&  (!is_admin())) {
        $query->is_search = false;
        $query->query_vars[s] = false;
        $query->query[s] = false;

        // to error
        if ($error == true) {
            $query->is_404 = true;
        }
    }
}
add_action('parse_query', 'fb_filter_query');

function wpcf7fibabc_wp_footer()
{
?>
    <script type="text/javascript">
        document.addEventListener('wpcf7submit', function(event) {
            // console.log('Envio de form de inscripcion (submit)');
            // console.log(event);
            var ajaxLoaderCF7 = document.getElementsByClassName('ajax-loader');
            ajaxLoaderCF7[0].classList.add("is-active");
            var wpcf7Status = event.detail.apiResponse.status;
            sendCSInscripcion(wpcf7Status);
        }, false);
        document.addEventListener('wpcf7mailsent', function(event) {
            // console.log('Envio de form de inscripcion (mailsent)');
            // console.log(event);
        }, false);
        document.addEventListener('wpcf7mailfailed', function(event) {
            // console.log('Envio de form de inscripcion (mailfailed)');
            // console.log(event);
        }, false);
        document.addEventListener('wpcf7invalid', function(event) {
            // console.log('Envio de form de inscripcion (invalid)');
            // console.log(event);
        }, false);
        document.addEventListener('wpcf7spam', function(event) {
            // console.log('Envio de form de inscripcion (spam)');
            // console.log(event);
        }, false);
    </script>
<?php
}
add_action('wp_footer', 'wpcf7fibabc_wp_footer');

function fibabc_amp_print_metas()
{
?>
    <!-- CONSENT AMP - FIBABC -->
    <script async custom-element="amp-consent" src="https://cdn.ampproject.org/v0/amp-consent-0.1.js"></script>
    <!-- CONSENT AMP - FIBABC -->

    <!-- AMP-GEO - FIBABC -->
    <script async custom-element="amp-geo" src="https://cdn.ampproject.org/v0/amp-geo-0.1.js"></script>
    <!-- AMP-GEO - FIBABC -->

    <!-- AMP - ANALYTICS -->
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    <!-- AMP - ANALYTICS -->

    <!-- Template Mustache - FIBABC -->
    <script async="" custom-template="amp-mustache" src="https://cdn.ampproject.org/v0/amp-mustache-0.2.js"></script>
    <!-- Template Mustache - FIBABC -->

    <!-- AMP GOOGLE CLIENT ID API - FIBABC -->
    <meta name="amp-google-client-id-api" content="googleanalytics">
    <!-- AMP GOOGLE CLIENT ID API - FIBABC -->

    <!-- AMP DIDOMI - FIBABC -->
    <meta name="amp-consent-blocking" content="" />
    <!-- AMP DIDOMI - FIBABC -->
<?php
}
add_action('amp_post_template_head', 'fibabc_amp_print_metas');
add_filter('wpcf7_support_html5_fallback', '__return_true');


add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;

    if ($pagenow === 'edit-comments.php') {
        wp_redirect(admin_url());
        exit;
    }

    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});
