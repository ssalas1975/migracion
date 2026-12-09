<?php
class StatsHelper
{
    public static function getMostViewed($limit, $section, $content_type = 1, $tag = '')
    {

        if ($tag) {

            $tag = preg_replace('/[^a-zA-Z0-9]/m', "", $tag);
        }

        $url = 'https://stats.abc.es/stats/v2/most-viewed/json?content_type=1&tags=guiarestaurantes&limit=10';
        $decoded_url = urldecode($url);

        // $json = json_decode(utf8_decode(file_get_contents(get_option('guiarestaurantes_stats_url') . "most-viewed/json?content_type=" . $content_type . "&click_type=1&tags=" . $tag . "&limit=" . $limit . "&section=" . $section)));

        $json = json_decode(utf8_decode(file_get_contents($decoded_url)));
        return $json;
    }
}
