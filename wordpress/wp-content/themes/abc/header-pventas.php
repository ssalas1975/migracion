<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">
	<title><?php the_title(); ?></title>
	        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
			<script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-cmp-position="bottom"></script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/carousel.css" media="screen">

	<?php wp_head(); ?>
	<meta name="viewport" content="width=device-width, user-scalable=no" />
	<meta name="MobileOptimized" content="width" />
	<meta name="apple-mobile-web-app-capable" content="yes" />
    <!--AQUI AGREGAS LO QUE QUIERA AHORA SOLO SALDRA EN P VENTAS-->
    <!--<script type="text/javascript" charset="utf-8" src="https://code.jquery.com/jquery-3.1.0.min.js"></script>-->
    <script src="/wp-content/themes/abc/jquery.validate.min.js"></script>
<script type="text/javascript" charset="utf-8">
jQuery(document).ready(function()
{
	//validacion formulario
	jQuery("#formData").validate({

		rules: {
			valor: {
		 		required: true,
		 		maxlength:
		 			function(element)
		 			{
		 				if( jQuery("#tipo").val() == 0 )
		 					return 5;
		 				else
		 					return 125;
		 			},
		 		minlength:
		 			function(element){
		 			if( jQuery("#tipo").val() == 0 )
	 					return 5;
	 				else
	 					return 1;
		 			}
		  	}
		},
		submitHandler: function(form) {
			var pTipo=jQuery("#tipo").val();
			var pValor=jQuery("#valor").val();

			if( pTipo == '0' )
			{
				jQuery('#listado').html('<iframe  scrolling="no" src="https://servicios.gpress.renr.es/manager/localizadorapiv3/mapabonos.jsp?cp='+jQuery('#valor').val()+'&mostrar=all&h=500&w=100p" width="100%" height="520">');
			}
			else
			{
				jQuery('#listado').html('<iframe  scrolling="no" src="https://servicios.gpress.renr.es/manager/localizadorapiv3/mapabonos.jsp?dir='+jQuery('#valor').val()+'&mostrar=all&h=500&w=100p" width="100%" height="520">');
			}
		}
	});
});

function modificarPlaceHolder(tipoBusqueda)
{
	if (tipoBusqueda == 0)
		jQuery("#valor").attr("placeholder", "Teclee cód. postal...");
	else if(tipoBusqueda == 1)
		jQuery("#valor").attr("placeholder", "Teclee dirección...");
}

</script>
<?php do_action('analytical_header'); ?>
</head>

<body <?php body_class(); ?>>
<?php //do_action('vocento_analytics_after_body_start');?>
<?php do_action('analytical_body'); ?>
<div id="page">

		<header id="menu">
			<nav id="site-navigation" class="main-navigation">
				<?php
                    wp_nav_menu();

                ?>
			</nav>

			<div id="secondNav">
				<?php
wp_nav_menu(array('theme_location' => 'secondary' )); ?>
			</div>

		</header>