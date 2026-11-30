<div class="listado modulo galeria">
    <h2>Galería</h2>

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
            $galeria_id  = $galeria[0]->ID;
            $ids_string  = get_field('imagenes_galeria', $galeria_id);

            if ($ids_string) :
                $ids = array_map('trim', explode(',', $ids_string));
                $ultimas = array_slice(array_reverse($ids), 0, 4);

                foreach ($ultimas as $id) :
                    $thumb = wp_get_attachment_image_url($id, 'full');
                    $alt   = get_post_meta($id, '_wp_attachment_image_alt', true);
                    ?>
                    <figure class="item">
                        <img src="<?php echo esc_url($thumb); ?>"
                             alt="<?php echo esc_attr($alt ?: 'Foto de la galería'); ?>">
                    </figure>
                <?php endforeach;
            endif;
        endif; ?>
    </section>
    <nav class="mas">
        <a href="<?php echo home_url(); ?>/galeria/galeria/">
            más fotos &gt;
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


       