<div class="sidebar-detalle-coche home-detalle-firts">
    <?php require( dirname( __FILE__ )."/candidatos-widget.php"); ?>
	<?php dynamic_sidebar( 'sidebar-after-gallery-home' ); ?>
</div>
<div class="sidebar-detalle-coche home-detalle">
	<div class="inner">
		<div class="title-ranking">Ranking</div>
		<div id="widget-container-ranking">
			<?php dynamic_sidebar( 'sidebar-table-post' ); ?>
		</div>
		<div class="robapaginas">
			<?php dynamic_sidebar( 'sidebar-robapaginas-post' ); ?>
		</div>
	</div>
</div>