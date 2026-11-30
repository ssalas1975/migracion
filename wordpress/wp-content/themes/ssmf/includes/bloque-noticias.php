<!-- NOTICIAS -->
<div class="listado modulo">
    <h2>Noticias</h2>
    <?php
    // Consulta: últimas 4 noticias ordenadas por fecha descendente
    $noticias = get_posts([
        'post_type'      => 'noticia',
        'posts_per_page' => 4,
        'orderby'        => 'date',
        'order'          => 'DESC'
    ]);

    if ($noticias): 
        foreach ($noticias as $noticia):
            $titulo = get_the_title($noticia->ID);
            $foto   = get_the_post_thumbnail($noticia->ID, 'medium');
            $url    = get_permalink($noticia->ID);
    ?>
        <article>
            <figure>
                <a href="<?php echo esc_url($url); ?>">
                    <?php if ($foto): ?>
                        <?php echo $foto; ?>
                    <?php endif; ?>
                    <figcaption>
                        <?php if ($titulo): ?>
                            <p><?php echo esc_html($titulo); ?></p>
                        <?php endif; ?>
                    </figcaption>
                </a>
            </figure>
        </article>
    <?php 
        endforeach;
    else: ?>
        <p>No hay noticias disponibles en este momento.</p>
    <?php endif; ?>                    

    <nav class="mas">
        <a href="<?php echo esc_url(get_post_type_archive_link('noticia')); ?>">
            más noticias &gt;
        </a>
    </nav>    
</div>

<!-- FIN NOTICIAS -->
         