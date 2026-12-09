<?php
/*
Template Name: Mapa
 */

$lat=false;
$lng=false;
$title="";
$web="";
$is_single=false;
$is_loc=false;
$posts_array=array();

if(isset($_GET['pid']))
{
    $post=get_post($_GET['pid']);
    if($post){
        $title=$post->post_title;
        $web=get_post_meta($post->ID,'web',true);
        $mapa=get_post_meta($post->ID,'mapa',true);
        if($mapa){
            $lat=$mapa['lat'];
            $lng=$mapa['lng'];
            $is_single=true;
        }


    }
}else
{
    if(isset($_GET['lid']) && isset($_GET['tax']))
    {

        $term=get_term($_GET['lid'],$_GET['tax']);

        if($term)
        {

            $posts=guiarestaurantes_get_post_taxonomy_unlocked_provincia($term->term_id,$term->taxonomy,-1);


            $is_loc=true;
            foreach($posts->posts as $post){
                $p=[];
                $p['title']=$post->post_title;
                $p['web']=get_post_meta($post->ID,'web',true);
                $mapa=get_post_meta($post->ID,'mapa',true);
                if($mapa){
                    $p['lat']=$mapa['lat'];
                    $p['lng']=$mapa['lng'];
                    $p['link']=get_permalink($post->ID);
                    array_push($posts_array,$p);
                }

            }
        }

    }

}


?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <meta charset="utf-8" />
    <style>
        /* Always set the map height explicitly to define the size of the div
       * element that contains the map. */
        #map {
            height: 100%;
        }
        /* Optional: Makes the sample page fill the window. */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
    </style>
    <script src="<?php echo get_template_directory_uri()?>/assets/js/maps-helper.js"></script>
</head>
<body>
    <div id="map"></div>
    <script>

        function initMap() {
         <?php
              if($is_single){
              echo "initGmapsSingle(".$lat.",".$lng.",'".$title."','".$web."');";
              }
              else{
              if($is_loc)
              echo "initGmapsLocalidad(".json_encode($posts_array).");";
              }
              ?>
}
    </script>
   
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=<?php echo guiarestaurantes_acf_google_map_api(array())['key'] ?>&callback=initMap"></script>
</body>
</html>
