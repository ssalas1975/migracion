<?php

/**
 * VCLM_Gigya_srv short summary.
 *
 * VCLM_Gigya_srv description.
 *
 * @version 1.0
 * @author j.godoy
 */
class GigyaHelper
{



    static function  GET_MOST_COMMENTED($category,$showlast=false,$maxage=false,$tags=false,$limit=5){


        $stats_url= "http://comments.eu1.gigya.com/comments.getTopStreams?apiKey=".get_site_option("gigya_apikey");

        if($category)
            $stats_url.="&categoryID=".$category;

        if($tags)
            $stats_url.="&streamTag=".$tags;

        if($maxage)
            $stats_url.="&maxStreamAge=".$maxage;

        if($showlast)
            $stats_url.="&includeLastComment=".$showlast;



        $stats_url.="&limit=".$limit;


        //Json petición
        $json_results=json_decode(GigyaHelper::CURL($stats_url));


        return $json_results;

    }

    static function  GET_CATEGORIES($cache_time=5){


        $stats_url= "https://comments.eu1.gigya.com/comments.getCategories?apiKey=".get_site_option("gigya_apikey")."&secret=".get_site_option("gigya_secretkey");

        //Json petición
        $json_results=json_decode(GigyaHelper::CURL($stats_url));


        return $json_results;

    }

    static function CURL($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_REFERER, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}