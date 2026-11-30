<?php
// Campo de relación (puede devolver ID o post object según configuración de ACF)
$localizacion = get_field('localizacion');

if ($localizacion) {
    // Si devuelve un ID, obtenemos el post
    if (is_numeric($localizacion)) {
        $localizacion = get_post($localizacion);
    }

    // Ahora tenemos el objeto WP_Post de la ubicación
    $mapa        = get_field('mapa', $localizacion->ID);
    $como_acudir = get_field('como_acudir', $localizacion->ID);
    $direccion   = get_field('direccion', $localizacion->ID);
    $lugar       = get_the_title($localizacion->ID);
    ?>

<!-- $mapa = get_field('mapa'); // Código embed de Google Maps
$como_acudir = get_field('como_acudir'); // Información adicional
$direccion = get_field('direccion'); // Dirección física
$lugar = get_field('lugar'); // Lugar de la jornada
?> -->

<?php if ($mapa || $como_acudir || $direccion || $lugar): ?>
<div class="localizacion">
    
    <?php if ($mapa): ?>
        <?php echo $mapa; ?>
    <?php endif; ?>

    <div class="info">
        <?php if ($como_acudir): ?>
            <?php echo wp_kses_post($como_acudir); ?>
        <?php endif; ?>

        
        <?php if ($lugar): ?>    
        <div class="direccion">
            <div class="lugar">
                <strong><?php echo esc_html($lugar); ?></strong>
            </div>            
            <?php if ($direccion): ?>
            <?php echo esc_html($direccion); ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php } ?>