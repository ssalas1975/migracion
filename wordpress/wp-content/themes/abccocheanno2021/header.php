<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<title><?php wp_title('&raquo;','true','right'); ?></title>
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php endif; ?>
	<link href="//fonts.googleapis.com/css?family=Open+Sans+Condensed:300,700|Ubuntu:400,700" rel="stylesheet">
	<link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>" type="text/css" media="all" />
	<?php wp_head(); ?>
	<link href="//cdn.rawgit.com/noelboss/featherlight/1.5.0/release/featherlight.min.css" type="text/css" rel="stylesheet" />
</head>

<body <?php body_class(); ?>>
    <?php getVocentoTrackingBody(); ?>
	<div id="widget-container-head">
		<?php dynamic_sidebar( 'sidebar-head' ); ?>
	</div>
    <div id="sidebar_patrocinadores_top">
        <?php dynamic_sidebar( 'sidebar-very-top' ); ?>
    </div>

	<header id="blog-header">
		<div class="inner">
			<div id="hamburger-toggler-xs">
				<div class="inner">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
			<?php endif; ?>
			<span class="sidebar-patrocinadores"><?php dynamic_sidebar( 'sidebar-patrocinadores' ); ?></span>
			<div id="hamburger-toggler">
				<div class="inner">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
            <div id="header-user-info" style="cursor:pointer;">
                <span class="acceso">
                    <span class="user-logged-in gigya-logged-in" style="display: none;">
                        <a class="gigya-logout-link">
                            <span class="log-usuario">
                                <span class="icono">
                                    <div class="gigya-welcome">
                                      <img class="gigya-user-thumbnail"/>
                                    </div>
                                </span>
                            </span>
                        </a>
                    </span>
                    <span class="user-logged-out gigya-logged-out">
                        <a class="gigya-login-link"><div class="divLoginGigya"></div></a>
                    </span>
                </span>
            </div>
			<nav id="menu-container">
				<div class="inner">
					<div id="main-menu">
						<?php
							wp_nav_menu( array(
								'theme_location' => 'main-menu',
								'menu_class'     => 'main-menu',
							) );
						?>
					</div>
					<div id="hamburger-menu">
						<i class="hide-xs fa-close fa"></i>
						<div class="hamburger-title"></div>
						<?php
							wp_nav_menu( array(
								'theme_location' => 'hamburger-menu',
								'menu_class'     => 'hamburger-menu',
							) );
						?>
						<div class="redes-sociales">
							<span class="redes-title">Compártelo en tu red favorita:</span>
							<?php dynamic_sidebar( 'redes-sociales' ); ?>
						</div>
					</div>
				</div>
			</nav>
		</div>
	</header>