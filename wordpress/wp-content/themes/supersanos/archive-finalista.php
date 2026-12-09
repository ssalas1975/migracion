<?php get_header(); ?>
<?php 
    $args = array (
        'post_type' => 'receta',
        'orderby' => 'rand',
        'meta_key'   => 'validada',
        'meta_value'   => true,
     );

    $the_query =  new WP_Query( $args );
  ?>
<?php if( $the_query->have_posts() ): ?>
<?php while( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php endwhile;?>
<?php endif;?>
<?php get_footer(); ?>