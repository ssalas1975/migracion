<?php
class PayWallUtils
{

    /**
     * Mira si el plugin está activo a nivel de red
     */
    public static function paywall_is_plugin_active_for_network()
    {
        return is_plugin_active_for_network(VOCENTO_PAYWALL_PLUGIN_NAME."/paywall.php");
    }


    /**
     * De la WP_Query enviada mira si el post type es premium
     */
    public static function is_premium_single($wpquery)
    {
        $result = false;

        if ($wpquery->is_single && $wpquery->found_posts) {
            $post = $wpquery->post;
            $result = PayWallUtils::is_premium_post_type($post->post_type);
        }

        return apply_filters("paywall_is_premium_single", $result, $wpquery);
    }

    /**
     * De la WP_Query enviada mira si el premium está deshabilitado
     */
    public static function is_premium_disabled($wpquery)
    {
        $result = false;

        if ($wpquery->is_single && $wpquery->found_posts) {
            $post = $wpquery->post;
            $result = get_post_meta($post->ID, PayWallAdminMetaboxSettings::$PREMIUM_META_KEY, true);
            if ($result === null) {
                $result = false;
            }
        }

        return apply_filters("paywall_is_premium_disabled", $result, $wpquery);
    }


    /**
     * De la WP_Query enviada mira si el premium está obligado para un post que no tenga habilitado su post type como premium
     */
    public static function is_premium_forced_from_wpquery($wpquery)
    {
        $result = false;

        if ($wpquery->is_single && $wpquery->found_posts) {
            $post = $wpquery->post;
            return (PayWallUtils::is_post_forced_premium($post) && false==PayWallUtils::is_premium_post_type($post->post_type));
        }

        return apply_filters("paywall_post_force", $result, $wpquery);
    }


    /**
     * Mira si un post está oblidado a ser premium
     * @param mixed $post
     */
    public static function is_post_forced_premium($post)
    {
        $result = get_post_meta($post->ID, PayWallAdminMetaboxSettings::$FORCE_META_KEY, true);
        return ($result !== null);
    }


    /**
     * De la WP_Query enviada mira si el post type es premium
     */
    public static function is_premium_post_type($post_type)
    {
        $premium_post_types =PayWallOptionsManagerFactory::getManager()->getOption("posttypes");
        $result = false;
        $result = in_array($post_type, $premium_post_types);
        return apply_filters("paywall_is_premium_post_type", $result, $post_type);
    }

    /**
     * Devuelve si es una página de archivo premium o no partiendo de la Wp_Query
     */
    public static function is_premium_list($wpquery)
    {
        $premium_lists = PayWallOptionsManagerFactory::getManager()->getOption("lists");
        $result = false;

        if ($wpquery->is_home) {
            $result = in_array(PayWallListType::HOME, $premium_lists);
        } elseif ($wpquery->is_tax) {
            $result = in_array(PayWallListType::TAXONOMY, $premium_lists);
        } elseif ($wpquery->is_category) {
            $result = in_array(PayWallListType::CATEGORY, $premium_lists);
        } elseif ($wpquery->is_search) {
            $result = in_array(PayWallListType::SEARCH, $premium_lists);
        } elseif ($wpquery->is_tag) {
            $result = in_array(PayWallListType::TAG, $premium_lists);
        } elseif ($wpquery->is_author) {
            $result = in_array(PayWallListType::AUTHOR, $premium_lists);
        } elseif ($wpquery->is_archive) {
            $result = in_array(PayWallListType::ARCHIVE, $premium_lists);
        }


        return  apply_filters("paywall_is_premium_list", $result, $wpquery);
    }
}
