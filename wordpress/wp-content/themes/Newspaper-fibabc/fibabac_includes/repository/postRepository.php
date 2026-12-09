<?php
/**
 * Devuelve un array de id's con las coincidencias
 *
 * @param $page_title
 * @param array $post_type
 * @return array
 */
function get_posts_ids_by_title($pageTitle, $postType)
{
    global $wpdb;
    $query = $wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE post_title = %s AND post_type = %s", $pageTitle, $postType);

    $posts = $wpdb->get_results($query);

    $postsIds = array();
    if ($posts !== null) {
        foreach ($posts as $post) {
            $postsIds[] = $post->ID;
        }
    }

    return $postsIds;
}