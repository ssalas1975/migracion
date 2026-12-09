<?php
class PayWallRequestHandler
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

        add_action('parse_request', array('PayWallRequestHandler', 'parse_request'), 1, 1);
        add_action('query_vars', array('PayWallRequestHandler', 'register_query_vars'), 1, 1);
    }

    /**
     * Handle request parsing
     */
    public static function parse_request($request)
    {

        //Si "is_premium_forced_from_wpquery" (mi post type no es premium peroyo si) O mi post type es premium y no me han deshabilitado
        // if ((PayWallRequestHandler::is_forced_premium_content($request)) || ((PayWallRequestHandler::is_premium_single_content($request)) && !PayWallRequestHandler::is_premium_disabled($request))) {
        //     //Si hay $request es que ha sido detectada por el flujo de WP
        //     //Si no tiene las 'paywall vars' devolvemos el código ESI
        //     if ($request->request && !PayWallRequestHandler::exists_paywall_vars($request)) {
        //         if (apply_filters("paywall_must_return_esi", true)) {
        //             PayWallRequestHandler::exitWithESI(new WP_Query($request->matched_query));
        //             return;
        //         }
        //     }
        // }
        if (!is_admin()) {
            if (PayWallRequestHandler::is_premium_single_content($request)) {
                if ($request->request && !PayWallRequestHandler::exists_paywall_vars($request)) {
                    if (apply_filters("paywall_must_return_esi", true)) {
                        PayWallRequestHandler::exitWithESI(new WP_Query($request->matched_query));
                        return;
                    }
                }
            } elseif (array_key_exists("amp", $request->query_vars)) {
                return;
            } else {
                if (!isset($_GET['x-vocento-hide-content'])) {
                    $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                    PayWallRequestHandler::exitWithESIGeneral($request, $actual_link);
                    return;
                }
            }
        }
    }

    /**
     * Define constante indicando el tipo de acceso devuelto por evolok
     */
    public static function defineAccessType($accessType)
    {
        define("PAYWALL_ACCESS_TYPE", $accessType);
    }

    /**
     * Si es un single mira si pertenece a los post types marcados como premium
     */
    public static function is_forced_premium_content($request)
    {
        $wpquery = new WP_Query($request->matched_query);
        return PayWallUtils::is_premium_forced_from_wpquery($wpquery);
    }


    /**
     * Si es un single mira si pertenece a los post types marcados como premium
     */
    public static function is_premium_single_content($request)
    {
        $wpquery = new WP_Query($request->matched_query);
        return PayWallUtils::is_premium_single($wpquery);
    }

    /**
     * Si es un single mira si pertenece a los post types marcados como premium
     */
    public static function is_premium_list($request)
    {
        $wpquery = new WP_Query($request->matched_query);
        return PayWallUtils::is_premium_list($wpquery);
    }

    /**
     * Si es un single mira si pertenece a los post types marcados como premium
     */
    public static function is_premium_disabled($request)
    {
        $wpquery = new WP_Query($request->matched_query);
        return PayWallUtils::is_premium_disabled($wpquery);
    }


    /**
     * Check for paywall query vars
     */
    public static function exists_paywall_vars($request)
    {
        $existsPaywallVars = true;

        foreach (PayWallVars::getVariables() as $query_var) {
            if (!array_key_exists($query_var, $request->query_vars)) {
                $existsPaywallVars = false;
                break;
            }
        }

        return $existsPaywallVars;
    }


    /**
     * Register custom query vars
     */
    public static function register_query_vars($vars)
    {
        foreach (PayWallVars::getVariables() as $query_var) {
            $vars[] = $query_var;
        }
        return $vars;
    }


    /**
     *	End request and return ESI
     */
    public static function exitWithESI($wpquery)
    {
        die(PayWallESI::getESI($wpquery));
    }

    public static function exitWithESIGeneral($request, $actual_link)
    {
        die(PayWallESI::getESIGeneral($request, $actual_link));
    }
}
