<!-- LOCALIZACIONES -->
<div class="localizaciones">
    <h2>Localizaciones</h2>
    <?php
    // Obtener temporada activa
    $temporada_activa = get_option('ssmf_temporada_activa', 'primavera');

    // Buscar todas las localizaciones de la temporada activa
    $localizaciones = get_posts([
        'post_type'      => 'localizacion',
        'posts_per_page' => -1,
        'meta_key'       => 'orden',
        'orderby'        => 'meta_value_num', // importante si es número
        'order'          => 'ASC',
        'tax_query'      => [
        [
            'taxonomy' => 'temporada',
            'field'    => 'slug',
            'terms'    => $temporada_activa,
        ]
    ],
    ]);

    if ($localizaciones): 
        foreach ($localizaciones as $loc):
            $mapa      = get_field('mapa', $loc->ID);
            $direccion = get_field('direccion', $loc->ID);
            $lugar     = get_the_title($loc->ID); 
    ?>
        <div class="localizacion">
            <?php if ($mapa): ?>
                <?php echo $mapa; ?>
            <?php endif; ?>

            <div class="info">
                <?php if ($lugar): ?>
                    <h3><?php echo esc_html($lugar); ?></h3>
                <?php endif; ?>

                <?php if ($direccion): ?>
                    <p><?php echo nl2br(esc_html($direccion)); ?></p>
                <?php endif; ?>

            </div>
        </div>
    <?php 
        endforeach;
    else: ?>
        <p>No hay localizaciones disponibles en este momento.</p>
    <?php endif; ?>
</div>
<!-- FIN LOCALIZACIONES -->