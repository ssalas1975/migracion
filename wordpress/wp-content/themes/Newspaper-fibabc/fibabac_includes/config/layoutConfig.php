<?php

function layout_config()
{
    ?>
    <!-- <?php get_page_template_slug(); ?> -->

    <!--Voonto-->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-gdpr-migrate="cookie_20170731"></script>

    <?php
}
add_action('wp_head', 'layout_config');

function getVocentoConfig () {
    global $config;
    global $fibabc_post_types;

    $device = "desktop";
    if (fibabc_get_device() === "mobile")
        $device="mobile";

    $config = VocentoHeaderAPI::LOAD_VOCENTO_SCRIPTS($device,false);

    $current_post_id = get_the_ID();
    $current_post_type = '';
    $video_id = '';

    if(empty($current_post_id)) {
        $current_post_id = '';
    }else {
        $current_post_type = get_post_type($current_post_id);

        if(in_array($current_post_type, $fibabc_post_types)) {
            $video_id = get_post_meta($current_post_id, 'brightcove_id', true);
        }
    }

    $content = 'content: {
                types: '.json_encode($fibabc_post_types).',
                post: {
                    id: \''.$current_post_id.'\',
                    type: \''.$current_post_type.'\',
                    videoId: \''.$video_id.'\'
                }
            }';
    $config = str_replace("content: \"$$\"",$content,$config);

    //OAS
    $OAS_FILE=file_get_contents("https://www.abc.es/2015/includes_gdp/".$device."/configGDPMedio.json");
    $config=str_replace("media: \"$$\"","media: ".$OAS_FILE,$config);

    $blog="/";
    if(get_current_blog_id()!=1)
        $blog=get_blog_details()->path;

    $OAS_FILE=file_get_contents("https://www.abc.es/2015/includes_gdp/".$device."/externo/fibabc".$blog."configGDP.json");
    $config=str_replace("options: \"$$\"","options: ".$OAS_FILE,$config);

    $markup = fibabc_get_analytic_markup();
    $config=str_replace("'voc_se': 'blogs'","'voc_se': '".$markup['voc_se']."'", $config);
    $config=str_replace("'voc_se': 'fibabc'","'voc_se': '".$markup['voc_se']."'", $config);
    $config=str_replace("'voc_s1': ''","'voc_s1': '".$markup['voc_s1']."'", $config);
    $config=str_replace("'voc_s2': ''","'voc_s2': '".$markup['voc_s2']."'", $config);
    $config=str_replace("'voc_pu': 'methode'","'voc_pu': '".$markup['voc_pu']."'", $config);
    $config=str_replace("'voc_pr': '1'","'voc_pr': '".$markup['voc_pr']."'", $config);
    $config=str_replace("'voc_pl': 'm-responsive'","'voc_pl': '".$markup['voc_pl']."'", $config);
    $config=str_replace("'voc_idi': 'es'","'voc_idi': '".$markup['voc_idi']."'", $config);
    $config=str_replace("'voc_ed': 'nacional'","'voc_ed': '".$markup['voc_ede']."'", $config);
    $config=str_replace("'voc_ed': ''","'voc_ed': '".$markup['voc_ede']."'", $config);
    $config=str_replace("'slot': ''","'slot': '".$markup['slot']."'",$config);
    $config=str_replace("'voc_s3': ''","'voc_s3': '".$markup['voc_s3']."'", $config);
    $config=str_replace("'voc_s4': ''","'voc_s4': '".$markup['voc_s4']."'", $config);
    $config=str_replace("'voc_tn': 'portadilla'","'voc_tn': '".$markup['voc_tn']."'", $config);
    $config=str_replace("'voc_tc': 'portadilla'","'voc_tc': '".$markup['voc_tc']."'", $config);
    $config=str_replace("'voc_or': 'RL'","'voc_or': '".$markup['voc_or']."'", $config);
    $config=str_replace("'voc_au': ''","'voc_au': '".$markup['voc_au']."'", $config);
    $config=str_replace("'voc_top': ''","'voc_top': '".$markup['voc_top']."'", $config);
    $config=str_replace("'voc_fep': ''","'voc_fep': '".$markup['voc_fep']."'", $config);
    $config=str_replace("'voc_fem': ''","'voc_fem': '".$markup['voc_fem']."'", $config);
    $config=str_replace("'voc_tcnew': 'portadilla'","'voc_tcnew': '". $markup['voc_tcnew']."'",$config);
    $config=str_replace("'voc_tcnew': 'listado'","'voc_tcnew': '". $markup['voc_tcnew']."'",$config);
    $config=str_replace("'voc_ate': ''","'voc_ate': '".$markup['voc_ate']."'", $config);

    echo $config;
}
add_action('wp_head', 'getVocentoConfig');

function getVocentoTrackingBody () {
    $device = "desktop";
    if (fibabc_get_device() === "mobile")
        $device="mobile";

    echo VocentoHeaderAPI::LOAD_CUSTOM_BLOCK($device,false,'trackingBody');
}
add_action('td_wp_booster_after_header', 'getVocentoTrackingBody');