<?php
/**
 * @author afernandezg
 */
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

if( isset($_GET) && isset($_GET['secureParameter']) && $_GET['secureParameter'] == 'vocento' ){

    $args = array(
        'post_type'      => array('cortometrajes', 'i-cortos', '-60seg'),
        'post_status'    => 'publish',
        'numberposts'    => -1
    );

    $posts_array = get_posts($args);
    echo '<!-- Total Posts:';
    var_dump(count($posts_array));
    echo '-->';

    foreach($posts_array as $post){
        $valor = get_post_meta($post->ID, 'brightcove_views', true);
        $field_data = array( 'brightcove_views_ranking_30' => $valor);
        $post_data = array( 'ID' => $post->ID );
        $responseCFS = CFS()->save( $field_data, $post_data );
    }
}else{
    $response = '';
    echo $response;
}
exit;
/*
https://des-fibabc.abc.es/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/widgets/save-views-for-30-ranking.php?secureParameter=vocento
https://fibabc.abc.es/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/widgets/save-views-for-30-ranking.php?secureParameter=vocento
 */
