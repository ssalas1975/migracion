<div class="listado modulo galeria">
    <h2>Galeria</h2>

    <section id="grid" class="grid" aria-live="polite">
        <?php
        // Obtener la última galería publicada
        $galeria = get_posts(array(
            'post_type'      => 'galeria',
            'posts_per_page' => 1,
            'orderby'        => 'date',
            'order'          => 'DESC'
        ));

        if ($galeria) :
            $galeria_id = $galeria[0]->ID;

            // Obtener campo ACF tipo galería (array de imágenes)
            $imagenes_galeria = get_field('imagenes_galeria', $galeria_id);

            if ($imagenes_galeria) :
                // Quedarse con las 4 últimas imágenes
                $ultimas = array_slice(array_reverse($imagenes_galeria), 0, 4);

                foreach ($ultimas as $img) :
                    // ACF devuelve un array con varios datos de la imagen
                    $url = $img['url'];
                    $alt = $img['alt'] ?: 'Foto de la galería';
                    ?>
                    <figure class="item">
                        <img src="<?php echo esc_url($url); ?>"
                             alt="<?php echo esc_attr($alt); ?>">
                    </figure>
                <?php endforeach;
            endif;
        endif; ?>
    </section>

    <nav class="mas">
        <a href="<?php echo home_url(); ?>/galeria/galeria/">
            argazki gehiago &gt;
        </a>
    </nav>
</div>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" hidden role="dialog" aria-modal="true" aria-label="Visor de imagen">
  <button class="nav prev" id="navPrev" aria-label="Foto anterior">‹</button>
  <img id="lightboxImg" alt="">
  <button class="nav next" id="navNext" aria-label="Foto siguiente">›</button>
  <button class="close" id="closeLightbox" aria-label="Cerrar (Esc)">✕</button>
</div>


       