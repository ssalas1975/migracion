<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>

        <h1><?php the_title(); ?></h1>

        <div class="contenido-ponencia">
            <?php the_content(); ?>
        </div>



        <?php
        // Mostrar ponentes relacionados: campo ACF tipo Relación o Post Object
        $ponentes = get_field('ponentes'); // Este campo debe devolver un array de objetos WP_Post o IDs
        if ($ponentes):
            echo '<h2>Ponentes</h2><ul class="lista-ponentes">';
            foreach ($ponentes as $ponente) :
                // Si es ID, obtenemos el post
                if (is_numeric($ponente)) {
                    $ponente = get_post($ponente);
                }
                ?>
                <li>
                    <a href="<?php echo get_permalink($ponente->ID); ?>">
                        <?php echo get_the_title($ponente->ID); ?>
                    </a>
                </li>
            <?php
            endforeach;
            echo '</ul>';
        endif;
        ?>

    <?php endwhile; ?>
</main>
<?php get_footer(); ?>