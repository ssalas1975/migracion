<?php
class StatsHelper
{
	public static function getMostViewed($limit,$section,$content_type=5,$tag=''){

        if($tag)
        {

            $tag=preg_replace('/[^a-zA-Z0-9]/m',"",$tag);

        }



		$json=json_decode(utf8_decode(file_get_contents(get_option('guiarestaurantes_stats_url')."most-viewed/json?content_type=".$content_type."&click_type=1&tags=".$tag."&limit=".$limit."&section=".$section)));
		return $json;

	}
}
?>