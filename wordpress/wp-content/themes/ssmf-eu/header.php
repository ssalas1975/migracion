<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<script src="//static.vocento.com/voonto2/latest/voonto.js" data-experiment="vocento/script" data-cmp="true" data-cmp-position="bottom"></script>
<!-- start vocento analytics H --> 
<script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-analytics-id="ppll_pro" data-append="true"></script>
<script>TagManager.ready.then(function(){TagManager.track();});</script>

<!-- end vocento analytics H -->
</head>
<body <?php body_class(); ?>>
<!-- Start vocento analytics B -->
<noscript><img src="//sadbmetrics.gipuzkoademoda.com/b/ss/voceldiariovascoeventos, voces/1/G.4--S/123456789?pageName=&g=/js-noactive&v55=eldiariovascoeventos&c56=eldiariovascoeventos" width = "1" height = "1" border="0" /></noscript>
<!-- End vocento analytics B -->    
<header>

	<!--NAVEGACION-->
	<nav class="navigation site-nav">
		<a href="<?php echo home_url(); ?>" ><img class="logo" src="<?php echo get_template_directory_uri(); ?>/img/logos/sansebastian-moda-festival.svg" alt="San Sebastian Moda Festival" title="San Sebastian Moda Festival"></a>

		<!-- Toggle -->
		<input type="checkbox" id="nav-toggle" />
		<label for="nav-toggle" class="hamburger" aria-label="Abrir menú"><span class="bar"></span></label>

		<?php
		wp_nav_menu(array(
			'theme_location' => 'menu_principal',
			'container'      => false,
			'menu_class'     => 'nav',
			'fallback_cb'    => false,
			'walker'         => new Mi_Menu_Walker_Imagenes()
		));
		?>

			<!-- Overlay -->
		<label for="nav-toggle" class="overlay" aria-hidden="true"></label>
		
        <div class="extras">
            <ul>
                <li><a href="<?php echo home_url(); ?>/galeria/galeria/">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-fotos.svg" alt="Argazkiak" title="Argazkiak">
                </a></li>

                <li><a href="https://www.youtube.com/@Sansebastianmodafestival" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-videos.svg" alt="Bideoak" title="Bideoak"></a>
                </li>
                <?php
                        // 1. Obtener valor del directo
                        $directo_activa = get_option('ssmf_directo_activa', 'oculto');
                        if (($directo_activa == 'visible') and (!is_page_template('page-directo.php'))) { ?>
                            <li class="directo"><a href="<?php echo home_url(); ?>/directo/"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-live.gif" alt="live" border="0"><span>ZUZENEKORA</span></a></a></li>
                      <?php  }
                ?>
                <li><a href="https://www.sansebastianmodafestival.com/"><strong>ES</strong></a></li>
            </ul>
        </div>
	</nav>



    <!-- <nav>
        <?php //wp_nav_menu(array('theme_location' => 'menu-principal')); ?>
    </nav>
    Icono lupa 
    <div class="menu-search">
        <button id="search-toggle" aria-label="Buscar">
            🔍
        </button>
    </div>

     Formulario oculto 
    <div id="search-container" class="search-hidden">
        <?php //get_search_form(); ?>
    </div> -->

</header>