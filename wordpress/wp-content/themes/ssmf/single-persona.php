<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <?php if (get_field('foto')): ?>
            <img src="<?php the_field('foto'); ?>" alt="<?php the_title(); ?>">
        <?php endif; ?>
        <p><strong><?php the_field('cargo_profesion'); ?></strong></p>
        
    <?php endwhile; ?>

<?php //echo do_shortcode('[contact-form-7 id="1004" title="Formulario de contacto SSMF"]'); ?>

    

</main>
<?php get_footer(); ?>