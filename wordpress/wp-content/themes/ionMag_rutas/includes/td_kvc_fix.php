<?php
/**
 * Fix TEC Key Value Cache (KVC) initialization timing
 * 
 * TEC's 'plugins_loaded' hook runs Schema migrations that require a fully 
 * established DB connection.
 * 
 * Solution: Force wpdb to connect explicitly at the 'wp' hook using init().
 * This is more aggressive than get_instance(true) and ensures the connection
 * is fully established before TEC runs its migrations.
 */

add_action('wp', function() {
    global $wpdb;
    
    // Force wpdb to connect using init() - this is the most direct way
    // to ensure the database connection is fully established
    wpdb::init();
    
    // Verify the connection is working
    $wpdb->get_var("SELECT 1");
}, 1);
