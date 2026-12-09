<?php
class PayWallESI
{

    /**
     * Return the ESI XML
     */
    public static function getESI($wpquery)
    {
        return PayWallESI::composeESI($wpquery);
    }

    public static function getESIGeneral($request, $actual_link)
    {
        $template=PayWallESI::loadESITemplate();
        $template= PayWallESI::replaceESIValues($template, $wpquery);
        $template = PayWallESI::replaceListESIValuesGeneral($template, $request, $actual_link);
        return $template;
    }

    /**
     * Compose the ESI XML
     */
    private static function composeESI($wpquery)
    {
        $template=PayWallESI::loadESITemplate();
        $template= PayWallESI::replaceESIValues($template, $wpquery);
        return $template;
    }

    /**
     * Compose the ESI XML
     */
    private static function loadESITemplate()
    {
        return apply_filters("paywall_esi_template", file_get_contents(VOCENTO_PAYWALL__PLUGIN_DIR . "esi/default.xml"));
    }

    /**
     * replace the ESI XML
     */
    private static function replaceESIValues($template, $wpquery)
    {
        $template = PayWallESI::replaceConfigESIValues($template);
        if ($wpquery->is_single && $wpquery->found_posts) {
            $template = PayWallESI::replacePostESIValues($template, $wpquery->post);
        }
        
        if ($wpquery->is_archive) {
            $template = PayWallESI::replaceListESIValues($template, $wpquery);
        }
        
        return $template;
    }

    /**
     * replace the ESI XML with config data
     */
    private static function replaceConfigESIValues($template)
    {
        $metered = PayWallOptionsManager::getOption("metered") ? "Yes" : "No";

        $search = array("{#metered#}", "{#site#}", "{#vhost#}", "{#origen#}", "{#service#}", "{#evolock#}", "{#useragent#}");
        $replace = array($metered, trim(PayWallOptionsManager::getOption("site")), trim(PayWallOptionsManager::getOption("vhost")), trim(PayWallOptionsManager::getOption("origen")), trim(PayWallOptionsManager::getOption("service")), trim(PayWallOptionsManager::getOption("url")), urlencode($_SERVER['HTTP_USER_AGENT']));

        $template = str_replace($search, $replace, $template);

        return $template;
    }

    /**
     * replace the SCRIPT AMP with config data
     */
    private static function replaceConfigScriptAMPValues($template)
    {
        $metered = PayWallOptionsManager::getOption("metered") ? "Yes" : "No";

        $search = array("{#metered#}", "{#site#}", "{#vhost#}", "{#origen#}", "{#service#}", "{#evolock#}");
        $replace = array($metered, trim(PayWallOptionsManager::getOption("site")), trim(PayWallOptionsManager::getOption("vhost")), trim(PayWallOptionsManager::getOption("origen")), trim(PayWallOptionsManager::getOption("service")), trim(PayWallOptionsManager::getOption("urlamp")));

        $template = str_replace($search, $replace, $template);

        return $template;
    }



    /**
     * replace the ESI XML with post data
     */
    private static function replacePostESIValues($template, $post)
    {
        $articleId= apply_filters("paywall_article_id", $post);
        if ($articleId instanceof WP_Post) {
            $articleId=$post->ID;
        }

        $template = str_replace("{#articleId#}", $articleId, $template);
        // $template = str_replace("{#url#}", get_permalink($post->ID), $template);
        $template = str_replace("{#url#}", str_replace((($_SERVER["HTTPS"]) ? 'https' : 'http') . "://" . trim(PayWallOptionsManager::getOption("vhost")), "", get_permalink($post->ID)), $template);
        $template = str_replace('https://new2-www.abc.es', '', $template);

        $template = str_replace("{#authors#}", get_the_author_meta('user_login', $post->post_author), $template);

        $formatDate = date("dmYHis", strtotime($post->post_date));
        $template = str_replace("{#publish#}", $formatDate, $template);

        $category = get_the_category($post->ID);
        $template = str_replace("{#category#}", $category[0]->slug, $template);

        if ((get_option('paywalloptions')["closeBlogUsertype"]) == '0') {
            $extra = (get_post_meta($post->ID, "extra", true) == 'Yes') ? 'Yes' : 'No';
            $template = str_replace("{#extra#}", $extra, $template);
            $webtype = (get_post_meta($post->ID, "registerUser", true) == 'Yes') ? 'blog-premium' : trim(PayWallOptionsManager::getOption("webtype"));
            $template = str_replace("{#webtype#}", $webtype, $template);
        } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
            $extra = (get_post_meta($post->ID, "extra", true) == 'No') ? 'No' : 'Yes';
            $template = str_replace("{#extra#}", $extra, $template);
            $template = str_replace("{#webtype#}", trim(PayWallOptionsManager::getOption("webtype")), $template);
        } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
            $webtype = (get_post_meta($post->ID, "registerUser", true) == 'No') ? trim(PayWallOptionsManager::getOption("webtype")) : 'blog-premium';
            $template = str_replace("{#extra#}", "No", $template);
            $template = str_replace("{#webtype#}", $webtype, $template);
        } else {
            $template = str_replace("{#extra#}", "No", $template);
            $template = str_replace("{#webtype#}", "blog", $template);
        }

        if ($_GET['evolokdebug']==1) {
            PayWallESI::showComposeESI($template);
        }

        return $template;
    }

    /**
     * replace the ESI XML with list data
     */
    private static function replaceListESIValues($template, $wp_query)
    {
        // TODO aqui hay que ver como rellenamos la fecha de publicaci�n , articleId, etc..
        return $template;
    }

    /**
     * replace the ESI XML with list data General
     */
    private static function replaceListESIValuesGeneral($template, $request, $actual_link)
    {
        $articleId= apply_filters("paywall_article_id", $post);
        if ($articleId instanceof WP_Post) {
            $articleId=$post->ID;
        }
        
        $template = str_replace("{#articleId#}", $articleId, $template);
        // $template = str_replace("{#url#}", get_permalink($post->ID), $template);
        $template = str_replace("{#url#}", str_replace((($_SERVER["HTTPS"]) ? 'https' : 'http') . "://" . trim(PayWallOptionsManager::getOption("vhost")), "", $actual_link), $template);
        $template = str_replace('https://interno-guia-restaurantes.abc.es/', '/guia-restaurantes/', $template);
        
        $template = str_replace("{#authors#}", "", $template);

        $formatDate = date("dmYHis", strtotime("now"));
        $template = str_replace("{#publish#}", $formatDate, $template);

        if ($request->query_vars['category_name'] != null) {
            $template = str_replace("{#category#}", $request->query_vars['category_name'], $template);
        } else {
            $template = str_replace("{#category#}", "", $template);
        }
        
        if ((get_option('paywalloptions')["closeBlogUsertype"]) == '0') {
            $extra = (get_post_meta($post->ID, "extra", true) == 'Yes') ? 'Yes' : 'No';
            $template = str_replace("{#extra#}", $extra, $template);
            $webtype = (get_post_meta($post->ID, "registerUser", true) == 'Yes') ? 'blog-premium' : trim(PayWallOptionsManager::getOption("webtype"));
            $template = str_replace("{#webtype#}", $webtype, $template);
        } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
            $extra = (get_post_meta($post->ID, "extra", true) == 'No') ? 'No' : 'Yes';
            $template = str_replace("{#extra#}", $extra, $template);
            $template = str_replace("{#webtype#}", trim(PayWallOptionsManager::getOption("webtype")), $template);
        } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
            $webtype = (get_post_meta($post->ID, "registerUser", true) == 'No') ? trim(PayWallOptionsManager::getOption("webtype")) : 'blog-premium';
            $template = str_replace("{#extra#}", "No", $template);
            $template = str_replace("{#webtype#}", $webtype, $template);
        } else {
            $template = str_replace("{#extra#}", "No", $template);
            $template = str_replace("{#webtype#}", "blog", $template);
        }

        if ($_GET['evolokdebug']==1) {
            PayWallESI::showComposeESI($template);
        }
        return $template;
    }


    

    /**
    * Compose the SCRIPT AMP
    */
    private static function loadScriptAMP()
    {
        return apply_filters("paywall_esi_template", file_get_contents(VOCENTO_PAYWALL__PLUGIN_DIR . "esi/ampscript.html"));
    }

    /**
     * Return code for amp
     */
    public static function replaceAmpScriptValues($post)
    {
        $template = "";
        
        if (PayWallOptionsManager::getOption("amp") != null || PayWallOptionsManager::getOption("amp") != "") {
            $template=PayWallESI::loadScriptAMP();
            $template = PayWallESI::replaceConfigScriptAMPValues($template);
    
            if (isset($_COOKIE["voc_uid"])) {
                $data = str_replace('\"', '"', $_COOKIE['voc_uid']);
                // $arrayData = json_decode($data, true);
                $template = str_replace("{#loggedOut#}", 'false', $template);
                $template = str_replace("{#loggedIn#}", 'true', $template);
                $template = str_replace("{#userInfo#}", $data, $template);
            } else {
                $template = str_replace("{#loggedOut#}", 'true', $template);
                $template = str_replace("{#loggedIn#}", 'false', $template);
                $template = str_replace("{#userInfo#}", '[]', $template);
            }
     
            $articleId= apply_filters("paywall_article_id", $post);
            $idArticulo = '';
            if ($articleId instanceof WP_Post) {
                $articleId=$post->ID;
            }
            $template = str_replace("{#articleId#}", $articleId, $template);
            // $template = str_replace("{#url#}", get_permalink($post->ID), $template);
            $template = str_replace("{#url#}", str_replace((($_SERVER["HTTPS"]) ? 'https' : 'http') . "://" . trim(PayWallOptionsManager::getOption("vhost")), "", get_permalink($post->ID)), $template);
            $template = str_replace('https://new2-www.abc.es', '', $template);
            
            $template = str_replace("{#authors#}", get_the_author_meta('user_login', $post->post_author), $template);
    
            $formatDate = date("dmYHis", strtotime($post->post_date));
            $template = str_replace("{#publish#}", $formatDate, $template);
    
            $category = get_the_category($post->ID);
            $template = str_replace("{#category#}", $category[0]->slug, $template);

            if ((get_option('paywalloptions')["closeBlogUsertype"]) == '0') {
                $extra = (get_post_meta($post->ID, "extra", true) == 'Yes') ? 'Yes' : 'No';
                $template = str_replace("{#extra#}", $extra, $template);
                $webtype = (get_post_meta($post->ID, "registerUser", true) == 'Yes') ? 'blog-premium' : trim(PayWallOptionsManager::getOption("webtype"));
                $template = str_replace("{#webtype#}", $webtype, $template);
            } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '1') {
                $extra = (get_post_meta($post->ID, "extra", true) == 'No') ? 'No' : 'Yes';
                $template = str_replace("{#extra#}", $extra, $template);
                $template = str_replace("{#webtype#}", trim(PayWallOptionsManager::getOption("webtype")), $template);
            } elseif ((get_option('paywalloptions')["closeBlogUsertype"]) == '2') {
                $webtype = (get_post_meta($post->ID, "registerUser", true) == 'No') ? trim(PayWallOptionsManager::getOption("webtype")) : 'blog-premium';
                $template = str_replace("{#extra#}", "No", $template);
                $template = str_replace("{#webtype#}", $webtype, $template);
            } else {
                $template = str_replace("{#extra#}", "No", $template);
                $template = str_replace("{#webtype#}", "blog", $template);
            }
        }

        if ($_GET['evolokdebug']==1) {
            PayWallESI::showComposeESI($template);
        }

        return $template;
    }

    public static function showComposeESI($template)
    {
        $template = str_replace('esi:', 'OOO:', $template);
        print_r($template);
        die();
    }
}
