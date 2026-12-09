<?php if( !empty( $coche_url ) ): 
	
	$colores    = [];
	$llantas    = [];
	$tapicerias = [];
	$_def_color  = '';
	$_def_llanta = '';

	$ext = '.jpg';
	
	switch ($coche_url) {

		case 'peugeot-3008': 

			$colores = [
				'color_1' => 'Gris hurricane',
				'color_2' => 'Azul magnético',
				'color_3' => 'Gris artense',
				'color_4' => 'Gris amazonite',
				'color_5' => 'Metallic copper',
				'color_6' => 'Beige pyrite',
				'color_7' => 'Rojo ultimate',
				'color_8' => 'Blanco nacarado',
				'color_9' => 'Negro perla negra',
				'color_10' => 'Blanco banquise '
			];
			
			$llantas = [
				'A' => 'A',
				'B' => 'B',
				'C' => 'C',
			];

			$tapicerias = [
				'A' => 'Malla meco mistral'
			];
		break;
		case 'citroen-c3': break;
		case 'alfa-giulia': break;
		case 'fiat-tipo': break;
		case 'kia-niro': 
			$colores = [
				'aurora_black_pearl' => 'Aurora black pearl',
				'clear_white' => 'Clear white',
				'deep_cerulean' => 'Deep cerulean',
				'gravity_blue' => 'Gravity blue',
				'metal_stream' => 'Metal stream',
				'platinum_graphite' => 'Platinum graphite',
				'rich_espresso' => 'Rich espresso',
				'silky_silver' => 'Silky silver',
				'snow_white_pearl' => 'Snow white pearl',
				'temptation_red' => 'Temptation red'
			];
			$llantas = [
				'A' => 'Estándar'
			];

			$tapicerias = [
				'leaflet' => 'Leaflet'
			];

		break;
		case 'seat-ateca': 

			$ext = '.png';

			$colores = [
				'BM' => 'BM',
				'BS' => 'BS',
				'BWA' => 'BWA',
				'CB' => 'CB',
				'JG' => 'JG',
				'LB' => 'LB',
				'MB' => 'MB',
				'MEDB' => 'MEDB',
				'NW' => 'NW',
				'PR' => 'PR',
				'RG' => 'RG',
				'SO' => 'SO'
			];

			$llantas = [
				'A' => 'A',
				'B' => 'B',
				'C' => 'C'
			];

			$tapicerias = [
				'black' => 'Black',
				'blackcloth' => 'BlackCloth'
			];

		break;
		case 'hyundai-ioniq': 
			$colores = [
				'Aurora-Silver' => 'Aurora Silver',
				'Demitasse-Brown' => 'Demitasse Brown',
				'Iron-Gray' => 'Iron Gray',
				'Marina-Blue' => 'Marina Blue',
				'Phantom-Black' => 'Phantom Black',
				'Phoenix-Orange' => 'Phoenix Orange',
				'Platinum-Silver' => 'Platinum Silver',
				'Polar-White' => 'Polar White'
			];

			$llantas = [
				'A' => 'Estándar'
			];

			$tapicerias = [
				'cuero-beige' => 'Cuero Beige',
				'cuero-negro' => 'Cuero Negro'
			];
		break;
		case 'renault-megane': break;
		case 'volkswagen-tiguan': break;
		case 'infiniti-q30':
			
			$_def_color  = 'CAN';
			$_def_llanta = 'A';
			
			$colores = [
				'CAN' => 'CAN',
				'GAC' => 'GAC',
				'KAD' => 'KAD',
				'KH3' => 'KH3',
				'KYO' => 'KYO',
				'NAJ' => 'NAJ',
				'NAX' => 'NAX',
				'QAB' => 'QAB',
				'RBN' => 'RBN'
			];

			$llantas = [
				'A' => 'Cromado',
				'B' => 'Cromado y negro',
				'C' => 'Negro'
			];

			$tapicerias = [
				'beige' => 'Beige',
				'black' => 'Black',
				'blackcloth' => 'BlackCloth'
			];

			break;
		
		default:
			# code...
			break;
	}
	
?><article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div id="sticker-social-header" class="sticker-button-container">
        <a class="ico-red ico-mail" data-voc-vtm-info="sticky-mail" data-voc-vtm-id="compartirrrss" href="mailto:?subject=Mejor Coche de Año 2020&body=<?php echo get_site_url() . '/?' . urlencode($urlParams); ?>"></a>
        <span class="ico-red ico-facebook voc-share-fb" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-facebook"></span>
        <span class="ico-red ico-twitter voc-share-tw" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-twitter"></span>
        <a href="#" class="ico-red ico-whatsapp voc-share-wa" data-voc-vtm-id="compartirrrss" data-voc-vtm-info="sticky-whatsapp"></a>
    </div>
	<div id="header-detalle-coche" class="configurador-item entry-header parallax-window"  data-parallax="scroll" data-image-src="<?php echo get_stylesheet_directory_uri(); ?>/img/bgConfigurador.jpg">
		<div class="inner configurador">			
			<div class="column-right">
				<div id="configurador-detail-top">
					<span class="link-configurador-icon"></span>
					<?php /* the_title( '<h1 class="entry-title">', '</h1>' ); */ ?>
					<h1 class="entry-title">Configurador</h1>
		 			<div class="the-content"><?php the_content(); ?></div>
				</div>
			</div>
			<?php 
			$query = new WP_Query( array ( 'post_type' => 'coche', 'name' => $coche_url ) );
			while ( $query->have_posts() ) : 
				$query->the_post(); 
			?>
			<div class="column-left">
						
				<div id="configurador-container">
					<ul class="tabs">
						<li class="tab"><a class="tab-item active" href="#tab-color">Color <i class="fa fa-angle-down" aria-hidden="true"></i></a></li>
						<li class="tab"><a class="tab-item" href="#tab-llantas">Llantas <i class="fa fa-angle-down" aria-hidden="true"></i></a></li>
						<li class="tab"><a class="tab-item" href="#tab-tapiceria">Tapicería <i class="fa fa-angle-down" aria-hidden="true"></i></a></li>
					</ul>
					<div class="datos-container">
						<div class="tab-content-container">
							<div id="tab-color" class="tab-data active" data-name="Color" data-default="<?php echo $_def_color.$ext; ?>">
								<?php foreach( $colores as $url => $color ): ?>
								<div class="item-container">
									<div class="item-image-container">
										<img src="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url; ?>/s/colores/<?php echo $url; ?>.png" />
									</div>
									<div class="item-label" data-src="<?php echo $url.$ext; ?>"><?php echo $color; ?></div>
								</div>
								<?php endforeach; ?>
							</div>
							<div id="tab-llantas" class="tab-data"  data-name="Llantas" data-default="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url.'/llantas/'.$_def_llanta; ?>">
								<?php foreach( $llantas as $url => $llanta ): ?>
								<div class="item-container item-big">
									<div class="item-image-container">
										<img src="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url; ?>/s/llantas/<?php echo $url; ?>.png" />
									</div>
									<div class="item-label" data-src="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url.'/llantas/'.$url; ?>"><?php echo $llanta; ?></div>
								</div>
								<?php endforeach; ?>
							</div>
							<div id="tab-tapiceria" class="tab-data" data-name="Tapiceria">
								<?php foreach( $tapicerias as $url => $tap ): ?>
								<div class="item-container item-big item-alone">
									<div class="item-image-container">
										<img src="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url; ?>/s/tapiceria/<?php echo $url; ?>.png" />
									</div>
									<div class="item-label" data-src="<?php echo get_template_directory_uri(); ?>/comparador/<?php echo $coche_url; ?>/tapiceria/<?php echo $url; ?>.jpg"><?php echo $tap; ?></div>
								</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div id="configurador-resultado">
							<img id="imagen-resultado" src="" />
						</div>
					</div>
				</div>
			</div>
			<div class="column-right">
				<div id="configurador-detail">
					<div id="configurador-detail-coche">
						<h2 class="coche-title"><a href="/coche/<?php echo $coche_url; ?>"><?php echo get_the_title();?></a></h2>
						<div id="caracteristicas-container"></div>
					</div>
					<div class="share">
						<span class="redes-title">Compártelo en tu red favorita:</span>
						<?php dynamic_sidebar( 'redes-sociales' ); ?>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		<?php require( dirname( __FILE__ )."/../partial_templates/ranking.php"); ?>
	</div>
	<div id="block-sidebar">
		<?php dynamic_sidebar( 'sidebar-after-page' ); ?>
	</div>
</article>
<?php endif; ?>
<script id="configurador-detail-template" type="text/x-handlebars-template">
<ul class="caracteristicas">
{{#each caracteristica }}
  	<li class="item"><strong class="item-name">{{name}}</strong>: <span class="item-value">{{value}}</span></li>
{{/each}}
</ul>
</script>