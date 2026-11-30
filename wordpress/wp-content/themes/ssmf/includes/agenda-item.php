<article>
    <figure>
        <?php if ($item['foto']): ?>
            <img src="<?php echo esc_url($item['foto']); ?>" 
                 alt="<?php echo esc_attr($item['firma']->post_title); ?>" 
                 title="<?php echo esc_attr($item['firma']->post_title); ?>"/>
        <?php endif; ?>
        <figcaption>
            <p><?php echo esc_html($item['hora_inicio']); ?>
                <?php if ($item['hora_fin']) echo ' - ' . esc_html($item['hora_fin']); ?>
            </p>
            <p><?php echo esc_html($item['desfile']->post_title); ?> - <?php echo esc_html($item['firma']->post_title); ?></p>
        </figcaption>
    </figure>

    <div class="datos">
        <?php if ($item['hora_inicio']): ?>
        <p class="hora"><?php echo esc_html($item['hora_inicio']); ?>
        <?php if ($item['hora_fin']) echo ' - ' . esc_html($item['hora_fin']); ?>
        </p>
        <?php endif; ?>

        <div class="info">
            <h3><?php echo esc_html($item['desfile']->post_title); ?> - <?php echo esc_html($item['firma']->post_title); ?></h3>
            <h4><?php echo esc_html($item['titulo']); ?></h4>
            <?php //echo $item['firma']->descripcion ?>
            <?php echo apply_filters('the_content', $item['firma']->post_content); ?>
            

            <?php if ($item['personas']): ?>    
                <div class="ponentes">                   
                    <?php foreach ($item['personas'] as $ponente): 
                        $nombre = get_the_title($ponente->ID);
                        $foto   = get_field('foto', $ponente->ID);
                        $cargo  = get_field('cargo_profesion', $ponente->ID);
                    ?>
                        <div class="ponente">
                            <?php if ($foto): ?>
                                <figure><img src="<?php echo esc_url($foto); ?>" alt="<?php echo esc_attr($nombre); ?>" /></figure>
                            <?php endif; ?>
                            <p>
                                <strong><?php echo esc_html($nombre); ?></strong><br>
                                <?php echo esc_html($cargo); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div> 
            <?php endif; ?>
        </div>

        <?php if ($item['logo']): ?>    
            <div class="colaborador">
                <p>Colabora:</p>
                <img src="<?php echo esc_url($item['logo']); ?>" alt="" >
            </div>
        <?php endif; ?>
    </div>

    <div class="ajuste"></div> 
</article>
