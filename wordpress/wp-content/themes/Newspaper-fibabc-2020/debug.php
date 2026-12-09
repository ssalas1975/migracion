<?php

/**
 * @param $query WP_Query
 */
/*
function debug_query_pre_get_post($query) {
    if(false === isset($_GET['fibabc_debug'])) {
        return;
    }

    var_dump($query->is_404());

}

add_action( 'pre_get_posts', 'debug_query' );
*/

/**
 * @param WP $wp
 */
function debug_query($wp) {
    if(false === isset($_GET['fibabc_debug'])) {
        return;
    }

    var_dump($wp->query_vars);
}

//add_action('wp', 'debug_query');