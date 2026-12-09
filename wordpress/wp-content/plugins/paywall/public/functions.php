<?php

/**
 * Return template part from paywall path in theme folder
 * @param mixed $template
 * @param mixed $part
 * @return void
 */
function paywall__get_template_part($template, $part)
{
    return get_template_part(VOCENTO_PAYWALL__THEME_FOLDER . "/" . $template, $part);
}

/**
 * Return true or false if this post is premium
 * @param mixed $template
 * @param mixed $part
 * @return void
 */
function paywall__is_premium_post($post)
{
    $post_type_premium= PayWallUtils::is_premium_post_type($post->post_type);
    $premium_disabled=get_post_meta($post->ID, PayWallAdminMetaboxSettings::$PREMIUM_META_KEY, true);

    return $post_type_premium && !$premium_disabled;
}

/**
 * Return filtered content as set in admin
 * @param string
 * @return string
 */
// function paywall__filter_content($content)
// {
//     $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
//     if ($limit_characters_count) {
//         if (str_word_count($content, 0) > $limit_characters_count) {
//             $words = str_word_count($content, 2);
//             $pos = array_keys($words);
//             $text = substr($content, 0, $pos[$limit_characters_count]);
//         }
//         return "<p>".$text."</p>";
//     }

//     return paywall_limit_paragraphs($content);
// }
function paywall__filter_content($content)
{
    remove_filter('the_content', 'abcblogs_add_layer_inpage');
    
    $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
    if ($limit_characters_count) {
        // if (str_word_count($content, 0) > $limit_characters_count) {
        //     $content = str_replace("&nbsp;", "", $content);
        //     $words = str_word_count($content, 2, 'àèìòùáéíóúñ,.');
        //     $pos = array_keys($words);
        //     $text = substr($content, 0, $pos[$limit_characters_count]);
        // }
        // return "<p>".$text."</p>";


        $content = apply_filters('the_content', $content);
        $content = wp_strip_all_tags($content);
        $content = str_replace("&nbsp;", "", $content);
        $content = html_entity_decode($content);

        $words = str_word_count($content, 2, 'àèìòùáéíóú,.');
        $pos = array_keys($words);

        $text = substr($content, 0, $pos[$limit_characters_count]);
        return "<p>".$text."</p>";
    }

    return paywall_limit_paragraphs($content);
}
add_filter('paywall_content', 'paywall__filter_content');


function paywall_filter_spanPaywall_contnet($content)
{
    $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
    if ($limit_characters_count) {
        $contetToInsert = apply_filters('the_content', $content);
        $contetToInsert = wp_strip_all_tags($contetToInsert);
        
        $words = str_word_count($contetToInsert, 2, 'àèìòùáéíóú,.');
        $pos = array_keys($words);
        
        $uno = $words[$pos[($limit_characters_count+1)]];
        $dos = $words[$pos[($limit_characters_count+2)]];
        $tres = $words[$pos[($limit_characters_count+3)]];
        $cadenaBuscar = $uno . ' ' . $dos . ' ' . $tres;
        $content = apply_filters('the_content', $content);
        $tags = array("<strong>", "</strong>");
        $content = str_replace($tags, "", $content);
        $content = str_replace($cadenaBuscar, '</p><span class="paywall"><p>'.$cadenaBuscar, $content);
        return $content.'</span><!--fin class paywall-->';
    }
}
add_filter('paywall_spanPaywall_content', 'paywall_filter_spanPaywall_contnet');

function paywall_filter_spanPaywall_contnet_amp($content)
{
    $limit_characters_count = PayWallOptionsManagerFactory::getManager()->getOption("characters");
    if ($limit_characters_count) {
        $contetToInsert = apply_filters('the_content', $content);
        $contetToInsert = wp_strip_all_tags($contetToInsert);
        
        $words = str_word_count($contetToInsert, 2, 'àèìòùáéíóú,.');
        $pos = array_keys($words);
        
        $uno = $words[$pos[($limit_characters_count+0)]];
        $dos = $words[$pos[($limit_characters_count+1)]];
        $tres = $words[$pos[($limit_characters_count+2)]];
        $cadenaBuscar = $uno . ' ' . $dos . ' ' . $tres;
        $content = apply_filters('the_content', $content);
        $tags = array("<strong>", "</strong>");
        $content = str_replace($tags, "", $content);
        $content = str_replace($cadenaBuscar, '</p><div amp-access="result=\'ALLOW_ACCESS\'" amp-access-hide="" id="sebas"><span class="paywall"><p>'.$cadenaBuscar, $content);
        return $content.'</span></div>';
    }
}
add_filter('paywall_spanPaywall_contnet_amp', 'paywall_filter_spanPaywall_contnet_amp');


/**
 * Return limited text in paragraph count
 * @param mixed $content
 * @return mixed
 */
function paywall_limit_paragraphs($content)
{
    $num_paragraphs = PayWallOptionsManagerFactory::getManager()->getOption("paragraph");

    //Si no hay configuraci�n devolvemos contenido original
    if (!$num_paragraphs) {
        return $content;
    }

    preg_match_all("/(<p[^>]*>(.(?!\/p))+<\/p>)+/s", $content, $matches);

    $num_paragraphs = ($num_paragraphs != null || $num_paragraphs != '') ? intval($num_paragraphs) : 0;

    return implode('', array_slice($matches[0], 0, $num_paragraphs));
}




function paywall_amp_script($post)
{
    $templateScriptAMP = PayWallESI::replaceAmpScriptValues($post);
    echo $templateScriptAMP;
}

add_filter('paywall_script_amp', 'paywall_amp_script');
