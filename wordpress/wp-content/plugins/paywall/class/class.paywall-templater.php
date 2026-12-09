<?php
class PayWallTemplater
{
    private static $initiated = false;

    public static function init()
    {
        if (!self::$initiated) {
            self::init_hooks();
        }
    }

    /**
     * Initializes WordPress hooks
     */
    private static function init_hooks()
    {
        self::$initiated = true;

        add_action('template_include', array('PayWallTemplater', 'template_include'), 1, 1);
    }

    /**
     * Handle template action
     */
    public static function template_include($template)
    {
        global $wp_query;
        $hideConstantValue=false;
        //Si es un single o post type premium
        // if ((PayWallUtils::is_premium_forced_from_wpquery($wp_query)) || (PayWallUtils::is_premium_single($wp_query)  && !(PayWallUtils::is_premium_disabled($wp_query)))) {
        //     //Si los parámetros no son válidos, cargamos el template de /paywall
        //     if (false == PayWallTemplater::areValidPremiumVars()) {
        //         $hideConstantValue=true;
        //         $template = PayWallTemplater::compose_paywall_template($wp_query,$template);
        //     }
        // }
        // else{
        //     //Si es una lista premium
        //     if(PayWallUtils::is_premium_list($wp_query)){
        //         $hideConstantValue=true;
        //         $template = PayWallTemplater::compose_paywall_template($wp_query,$template);
        //     }
        // }
        $tipes = get_option('paywalloptions')["posttypes"];
        
        if (in_array("post", $tipes)) {
            if (get_post_meta($wp_query->queried_object_id, "extra", true) == 'Yes' || get_post_meta($wp_query->queried_object_id, "extra", true) == null) {
                if (false == PayWallTemplater::areValidPremiumVars()) {
                    $hideConstantValue=true;
                    $template = PayWallTemplater::compose_paywall_template($wp_query, $template);
                }
            }
        } else {
            if (get_post_meta($wp_query->queried_object_id, "extra", true) == 'Yes') {
                if (false == PayWallTemplater::areValidPremiumVars()) {
                    $hideConstantValue=true;
                    $template = PayWallTemplater::compose_paywall_template($wp_query, $template);
                }
            }
        }

        //Definimos constante
        PayWallTemplater::defineHideContentConstant($hideConstantValue);
        $accessType = $_GET[PayWallVars::getUserAccessType()];
        PayWallTemplater::defineAccessType($accessType);
        $userType = $_GET[PayWallVars::getUserTypeVar()];
        PayWallTemplater::defineUserType($userType);
        
        //Si  existe el template lo devolvemos
        if (file_exists($template)) {
            return apply_filters("paywall_template", $template);
        }

        //Salida por defecto cuando no hemos encontrado un template para pintar
        PayWallTemplater::exitWith500();
        return null;
    }


    /**
     * Define constante indicando si se debe ocultar el contenido o no
     * @param mixed $hideContent
     */
    public static function defineHideContentConstant($hideContent)
    {
        define("PAYWALL__HIDEN_CONTENT", $hideContent);
    }

    // /**
    //  * Define constante indicando el tipo de acceso devuelto por evolok
    //  */
    public static function defineAccessType($accessType)
    {
        define("PAYWALL_ACCESS_TYPE", $accessType);
    }

    // /**
    //  * Define constante indicando el tipo de usuario devuelto por evolok
    //  */
    public static function defineUserType($userType)
    {
        $userType = '';
        if (!isset($_COOKIE['voc_paywall'])) {
            $userType = 'anonimo';
        } else {
            $ocurrencia = strpos($_COOKIE['voc_paywall'], 'suscriptor');
            if ($ocurrencia === false) {
                $userType = 'registrado';
            } else {
                $userType = 'suscriptor';
            }
        }
        define("PAYWALL_USER_TYPE", $userType);
    }

    


    /**Comprueba que el hide-content tenga un valor válido */
    public static function areValidPremiumVars()
    {
        $hide_variable_value = $_GET[PayWallVars::getHideContentVar()];
       
        if (
            isset($_GET[PayWallVars::getHideContentVar()])
            && in_array($hide_variable_value, apply_filters("paywall_valid_" . PayWallVars::getHideContentVar() . "_values", ["no"]))
        ) {
            return true;
        }
        return false;
    }

    /**
     * Compose new paywall template
     */
    public static function compose_paywall_template($wpquery, $template)
    {
        $original_template =PayWallOptionsManagerFactory::getManager()->getOption("original_template");

        //Si usar los ficheros originales
        if ($original_template) {
            return PayWallTemplater::compose_paywall_template_original($template);
        }

        //Si quiere sobreescribir
        return PayWallTemplater::compose_paywall_template_overwrite($wpquery);
    }


    /**
     * Compose new paywall template path with original requested template
     */
    public static function compose_paywall_template_original($template)
    {
        $local_template_path = str_replace(get_template_directory(), "", $template);
        return VOCENTO_PAYWALL__THEME_OVERWRITE_PATH . $local_template_path;
    }


    /**
     * Compose new paywall template path with predefined templates
     */
    public static function compose_paywall_template_overwrite($wpquery)
    {
        $template="not_found";
        if ($wpquery->is_page) {
            $template="page.php";
        } elseif ($wpquery->is_single) {
            $template="single.php";
        } elseif ($wpquery->is_tax) {
            $template="taxonomy.php";
        } elseif ($wpquery->is_category) {
            $template="category.php";
        } elseif ($wpquery->is_search) {
            $template="search.php";
        } elseif ($wpquery->is_tag) {
            $template="tag.php";
        } elseif ($wpquery->is_author) {
            $template="author.php";
        } elseif ($wpquery->is_archive) {
            $template="archive.php";
        } elseif ($wpquery->is_home) {
            $template="home.php";
        }

        return VOCENTO_PAYWALL__THEME_OVERWRITE_PATH . $template;
    }

    /**
     *	End request and return 500
     */
    public static function exitWith500()
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 500 Internal Server Error', true, 500);
        http_response_code(500);
        exit;
    }
}
