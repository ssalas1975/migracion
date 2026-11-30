		<!--BOTON SUPLEMENTO-->
            <?php
            $bloque = get_page_by_title('Botón Suplemento', OBJECT, 'bloques');

            if ($bloque) :
                $url   = get_field('url', $bloque->ID);
                $img   = get_field('imagen', $bloque->ID);
                $texto = get_field('texto', $bloque->ID);
                $visible = get_field('boton_visible', $bloque->ID);
                if ($visible):
                if ($url && $img && $texto): ?>
                    <div class="botonsuplemento">
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
                            <img src="<?php echo esc_url($img['url']); ?>" 
                                alt="<?php echo esc_attr($texto); ?>" 
                                title="<?php echo esc_attr($texto); ?>">
                            <p><?php echo esc_html($texto); ?></p>
                        </a>
                    </div>
                <?php endif;
                endif;
            endif;
            ?>
        <!--FIN BOTON SUPLEMENTO-->