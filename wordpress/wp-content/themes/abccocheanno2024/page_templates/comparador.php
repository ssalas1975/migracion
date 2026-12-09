<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a class="ico-red ico-mail" data-voc-vtm-info="sticky-mail" data-voc-vtm-id="compartirrrss" href="mailto:?subject=Mejor Coche de Año 2020&body=<?php echo get_site_url() . '/?' . urlencode($urlParams); ?>"></a>
        <span class="ico-red ico-facebook voc-share-fb" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook"></span>
        <span class="ico-red ico-twitter voc-share-tw" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter"></span>
        <a href="#" class="ico-red ico-whatsapp voc-share-wa" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-whatsapp"></a>
    </div>
	<div id="content-detalle-page" class="generic">
		<div class="title-container">
			<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
		</div>
 		<?php the_content(); ?>
		<div id="comparador-container">
			<?php 
				$_info   = []; 	
				$_max    = 0;
				$_labels = [];
				$query = new WP_Query( array ( 'post_type' => 'coche', 'showposts' => 150, 'orderby' => 'title', 'order' => 'ASC' ) );
				while ( $query->have_posts() ) :
					$query->the_post(); 
					$labels  = explode(',', get_post_custom_values('propiedades_label')[0] );
					$valores = explode(',', get_post_custom_values('propiedades_valores')[0] );
					$color   = get_post_custom_values('color')[0];
					$id      = get_the_id();
					$nombre  = get_the_title();
					$_info[ $id ] = [
						'id' 	 => $id,
						'color'  => $color,
						'nombre' => $nombre
					];
					foreach ($labels as $key => $lb) {
						$_info[ $id ]['propiedades'][ trim( mb_strtolower( $lb ) ) ] = ( array_key_exists($key, $valores) )? trim( $valores[$key] ) :0;
						if( $_info[ $id ]['propiedades'][ trim( mb_strtolower( $lb ) ) ] > $_max ){
							$_max = $_info[ $id ]['propiedades'][ trim( mb_strtolower( $lb ) ) ];
						}
					}
				?>
			<?php endwhile; ?>

			<?php 
				foreach ($_info as $idcoche => $coche) {
					foreach ($_info as $otroid => $otrocoche) {
						//$_info[ $otroid ]['propiedades'] = array_merge( $_info[ $otroid ]['propiedades'] , $_info[ $idcoche ]['propiedades'] );
						foreach ($_info[ $otroid ]['propiedades'] as $propiedad => $valor) {
							if( !array_key_exists( $propiedad , $_info[ $idcoche ]['propiedades'] ) ){
								$_info[ $idcoche ]['propiedades'][ $propiedad ] = 0;
							}
						}
					}
				}
			?>
			<?php //echo '<pre>--';print_r( $_info );echo '</pre>'; ?>
			<?php
				$firstkey = array_keys( $_info )[0];
				$_aux  = array_keys( $_info[ $firstkey ]['propiedades'] );
				foreach ($_aux as $label) {
					array_push( $_labels , '"'.mb_convert_case($label, MB_CASE_TITLE, "UTF-8").'"' );
				}
			?>
			<?php //echo '<pre>';print_r( $_labels );echo '</pre>'; ?>

			<script type="text/javascript">
				//var __labels = ["Seguridad", "Imagen", "Potencia", "Tamaño", "Confort", "Calidad/Precio", "Línea", "Emisiones"];
				var __labels = [<?php echo implode(',', $_labels ) ?>];
				var __max    = <?php echo $_max; ?>;
			</script>
			<div id="coches-list">
				<span class="coches-list-label">
					Seleccione los vehículos que desea comparar:
					<i class="fa fa-angle-down" aria-hidden="true"></i>
				</span>
				<?php
					$coches = [];
					foreach ($_info as $coche) {
						/* $coches[  ] => [
							'color' => '0000ff',
							'datos' => '1,3,5,5,1,2,2,3'
						] */
						$coches[ $coche['nombre'] ]['color'] = str_replace("#", "", $coche['color'] );
						$coches[ $coche['nombre'] ]['datos'] = implode(',', $coche['propiedades'] );
					}
				?>
				<ul id="coches-selector" class="coches-list">
				<?php foreach( $coches as $key => $coche ): ?>
					<li class="coche-item">
						<span class="check">
							<i class="fa fa-check" aria-hidden="true"></i>
						</span>
						<span class="color-item" style="background-color: #<?php echo $coche['color']; ?>;" data-color="<?php echo $coche['color']; ?>"></span>
						<input type="hidden" value="<?php echo $coche['datos']; ?>" class="datos-stats" name="datos_stats" />
						<div class="item-label"><?php echo $key; ?></div>
					</li>
				<?php endforeach; ?>
					<li class="close"><span>Cerrar</li>
				</ul>
				<ul id="coches-xs" class="coches-list"></ul>
			</div -->
			<div id="estadisticas-container">
				<canvas id="canvas" width="450" height="450"></canvas>
				<div id="leyenda">
					<p class="title">Leyenda</p>
					<ul>
						<li><strong>Motor</strong>: 10 el que más potencia y 1 el que menos</li>
						<li><strong>Consumo</strong>: 10 el que menos consume y 1 el que más consume.</li>
						<li><strong>Emisiones</strong>: 10 el que menos emite y 1 el que más emite</li>
						<li><strong>Velocidad</strong>: 10 el más rápido y 1 el menos rápido</li>
						<li><strong>Maletero</strong>: 10 el que más maletero tiene y 1 el que menos</li>
						<li><strong>Tamaño</strong>: 10 el más grande y 1 el más pequeño</li>
						<li><strong>Precio</strong>: 10 el más barato y 1 el más caro</li>
					</ul>
				</div>
			</div>
			<span class="clearfix"></span>
		</div>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>
