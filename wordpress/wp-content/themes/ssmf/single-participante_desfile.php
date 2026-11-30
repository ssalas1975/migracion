<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<?php get_header(); ?>
<main class="participante-desfile">
    <?php while (have_posts()) : the_post(); ?>

        <article class="participante">

            <!-- Foto del participante -->
            <?php 
            $foto = get_field('foto');
            if ($foto): ?>
                <div class="foto-participante">
                    <img src="<?php echo esc_url($foto); ?>" alt="<?php the_title(); ?>">
                </div>
            <?php endif; ?>

            <!-- Nombre -->
            <?php 
            $nombre = get_field('nombre');
            if ($nombre): ?>
                <h1 class="nombre-participante"><?php echo esc_html($nombre); ?></h1>
            <?php else: ?>
                <h1 class="nombre-participante"><?php the_title(); ?></h1>
            <?php endif; ?>

            <!-- Título -->
            <?php 
            $titulo = get_field('titulo');
            if ($titulo): ?>
                <h2 class="titulo-participante"><?php echo esc_html($titulo); ?></h2>
            <?php endif; ?>

            <!-- Descripción -->
            <?php 
            $descripcion = get_field('descripcion');
            if ($descripcion): ?>
                <div class="descripcion-participante">
                    <?php echo wp_kses_post($descripcion); ?>
                </div>
            <?php endif; ?>

            <!-- Logo del impulsor -->
            <?php 
            $logo = get_field('logo_colaborador');
            if ($logo): ?>
                <div class="logo-colaborador">
                    <img src="<?php echo esc_url($logo); ?>" alt="Logo impulsor">
                </div>
            <?php endif; ?>

            <!-- Fecha y hora -->
            <?php 
            $fecha_hora = get_field('fecha_hora');
            if ($fecha_hora): ?>
                <p class="fecha-hora"><strong>Fecha y hora:</strong> <?php echo esc_html($fecha_hora); ?></p>
            <?php endif; ?>

            <?php
            // Mostrar personas relacionados: campo ACF tipo Relación o Post Object
            $personas = get_field('personas'); // Este campo debe devolver un array de objetos WP_Post o IDs
            if ($personas):
                echo '<h2>personas</h2><ul class="lista-personas">';
                foreach ($personas as $persona) :
                    // Si es ID, obtenemos el post
                    if (is_numeric($persona)) {
                        $persona = get_post($persona);
                    }
                    ?>
                    <li>
                        <a href="<?php echo get_permalink($persona->ID); ?>">
                            <?php echo get_the_title($persona->ID); ?>
                        </a>
                    </li>
                <?php
                endforeach;
                echo '</ul>';
            endif;
            ?>

        </article>

    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
