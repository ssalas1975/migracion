<?php
/**
 * Header
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">

	<?php if (jevelin_option('responsive_layout')) : ?>
		<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php endif; ?>

	<?php
    /* Callback for older WordPress versions */
    if (!function_exists('has_site_icon') || ! has_site_icon()) : ?>
		<?php if (jevelin_option_image('favicon')) : ?>
			<link rel="icon" type="image/png" href="<?php echo jevelin_option_image('favicon'); ?>">
		<?php endif; ?>
	<?php endif; ?>

	<?php wp_head(); ?>
    <?php
        $is_mobile  = false;
        $plataformaContenido = "contenido-web";
        if (empty($_SERVER['HTTP_USER_AGENT'])) {
            $is_mobile = false;
            $plataformaContenido = "contenido-web";
        } elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Mobile') !== false // many mobile devices (all iPhone, iPad, etc.)
            || strpos($_SERVER['HTTP_USER_AGENT'], 'Android') !== false
            || strpos($_SERVER['HTTP_USER_AGENT'], 'Silk/') !== false
            || strpos($_SERVER['HTTP_USER_AGENT'], 'Kindle') !== false
            || strpos($_SERVER['HTTP_USER_AGENT'], 'BlackBerry') !== false
            || strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mini') !== false
            || strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mobi') !== false) {
            $is_mobile = true;
            $plataformaContenido = "m-responsive";
        } else {
            $is_mobile = false;
            $plataformaContenido = "contenido-web";
        }
    ?>
    <!-- ADOBE ANALYTICS -->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js" data-cmp="true" data-cmp-position="bottom"></script>
	<!--<script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd" data-analytics-id="ppnn_pro" data-self-hosted="false" data-legacy-krux="qsba75l5v" data-legacy-comscore-mmx="7715761" data-legacy-facebook="1571136016517980" data-legacy-dogtrack="//rrss.abc.es/pixel/js/ABCES" data-legacy-autotracking="true"></script>-->
    <script src="//static.vocstatic.com/tag-manager/latest/vtm.js" data-analytics-id="ppnn_pro" data-legacy-facebook="1571136016517980" data-legacy-dogtrack="//rrss.abc.es/pixel/js/ABCES" data-legacy-autotracking="true"></script>
	<script>
		// function mobileAndTabletCheck() {
		// 	let device = "contenido-web";
		// 	(function(a){if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino|android|ipad|playbook|silk/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4))) device = "m-responsive"})(navigator.userAgent||navigator.vendor||window.opera);
		// 	return check;
		// };
		TagManager.ready.then(function() {
			TagManager.set({
			seccion: 'eventos',
			subseccion1: '',
			subseccion2: '',
			subseccion3: '',
			subseccion4: '',
			titular: '<?php echo str_replace('/', '', $_SERVER[REQUEST_URI]) ?>',
			tipoDominio: '1',
			edicion: '',
			tipoContenido: 'landing',
			tipoContenidoA: 'landing',
			// plataformaContenido: mobileAndTabletCheck(),
            plataformaContenido: '<?php echo $plataformaContenido; ?>',
			sistemaPublicacion: 'wordpress',
			fechaPrimeraPublicacion: '',
			fechaModificacion: '',
			idioma: 'es',
			IDEvolok: '',
			firmaAutor: 'abc',
			origenContenido: 'otros',
			topics: 'eventos'
		}).track();});
	</script>
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-TMXBMF');</script>
    <!-- FIN ADOBE ANALYTICS -->

</head>
<body <?php body_class(); ?>>

<!-- Start vocento dtm+gtm+comscore -->
<noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-TMXBMF" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<div id="estadisticas" style="display:none"></div><div id="fb-root"></div>
<noscript><img src="//sadbmetrics.abc.es/b/ss/vocabces,voces/1/G.4--NS/1111111?pageName=&g=/js-noactive&v55=abces&c56=abces" width = "1" height = "1" border="0" /></noscript>
<!-- End vocento dtm+gtm+comscore -->


<?php
    /* Get Titlebar options */
    $titlebar_style_val = jevelin_post_option(jevelin_page_id(), 'header_style');
    $titlebar_style_val2 = (isset($titlebar_style_val['header_style'])) ? esc_attr($titlebar_style_val['header_style']) : 'default';

    /* Inlcude page loader HTML */
    get_template_part('inc/templates/page_loader');

    /* Header popup search */
    if (jevelin_option('header_search_style', 'style1') != 'style1') :
        get_template_part('inc/headers/header-search');
    endif;
?>

	<?php
        if (jevelin_header_right()) :
            /* Inlcude right header HTML */
            get_template_part('inc/headers/header-right-1');
        endif;
    ?>

	<div id="page-container" class="<?php echo jevelin_header_page_container(); ?>">
		<?php
            /* Inlcude page notice HTML */
            get_template_part('inc/templates/notice');

            /* Inlcude breadcrumbs HTML, if bottom titlebar style */
            if ($titlebar_style_val2 == 'bottom_titlebar') :
                get_template_part('inc/templates/titlebar');
            endif;

            /* Header Template */
            $header_builder_id = 0;
            $header_page_template = (jevelin_post_option(jevelin_page_id(), 'header_layout', 'default') != 'default') ? jevelin_post_option(jevelin_page_id(), 'header_layout', 'default') : 'default';
            $header_page_template_id = intval(str_replace('header-', '', $header_page_template));
            if ($header_page_template != 'default' && is_numeric(strpos($header_page_template, 'header-')) && $header_page_template_id && get_post_status($header_page_template_id) == 'publish') :
                $header_builder_id = $header_page_template_id;
            else :
                $header_template = (jevelin_option('header_layout') != '1') ? jevelin_option('header_layout') : '1';
                $header_template_id = intval(str_replace('header-', '', $header_template));

                if ($header_template != 'default' && is_numeric(strpos($header_template, 'header-')) && $header_template_id && get_post_status($header_template_id) == 'publish') :
                    $header_builder_id = $header_template_id;
                endif;
            endif;
        ?>


		<?php if (!in_array(get_post_type(get_the_ID()), array( 'shufflehound_header', 'shufflehound_footer' ))) : ?>
			<?php if (jevelin_post_option(jevelin_page_id(), 'header', 'on') != 'off') : ?>
				<?php if ($header_builder_id > 0) : ?>

					<div class="sh-header-template" role="banner" itemscope="itemscope" itemtype="http://schema.org/WPHeader">
						<?php if (current_user_can('manage_options')) : ?>
		                    <a target="_blank" href="<?php echo admin_url('post.php?vc_action=vc_inline&post_id='.intval($header_builder_id).'&post_type=shufflehound_header'); ?>" class="sh-header-builder-edit">
		                        <i class="ti-pencil"></i>
		                        <?php esc_html_e('Edit Header', 'jevelin'); ?>
		                    </a>
		                <?php endif;
                            if (class_exists('Vc_Manager')) :
                                Vc_Manager::getInstance()->vc()->addShortcodesCustomCss($header_builder_id);
                                $header_builder_id = (function_exists('pll_get_post')) ? pll_get_post($header_builder_id) : $header_builder_id;
                                $the_post = get_post($header_builder_id);
                                echo do_shortcode($the_post->post_content);
                            endif;
                        ?>
					</div>

				<?php else : ?>

					<div role="banner" itemscope="itemscope" itemtype="http://schema.org/WPHeader">
						<header class="primary-mobile<?php echo jevelin_header_mobile_style(); ?>">
							<?php /* Inlcude mobile header */
                                get_template_part('inc/headers/header-mobile');
                            ?>
						</header>
						<header class="primary-desktop<?php echo jevelin_header_desktop_style(); ?>">
							<?php /* Inlcude desktop header */
                                get_template_part('inc/headers/header-'.jevelin_header_layout());
                            ?>
						</header>
					</div>

				<?php endif; ?>
			<?php endif; ?>

			<?php
                /* Inlcude breadcrumbs HTML, if not bottom titlebar style */
                if ($titlebar_style_val2 != 'bottom_titlebar') :
                    get_template_part('inc/templates/titlebar');
                endif;
            ?>
		<?php endif; ?>


		<?php
            if (is_search()) {
                $class = ' sh-page-layout-default';
            } elseif (jevelin_post_option(jevelin_page_id(), 'page_layout', 'default') != 'full') {
                $class = ' sh-page-layout-default';
            } elseif (jevelin_post_option(jevelin_page_id(), 'page_layout', 'default') == 'full') {
                $class = ' sh-page-layout-full';
            }

            if (!is_singular('fw-portfolio')) :
                if (!is_search() && (jevelin_post_option(jevelin_page_id(), 'page_layout', 'default') == 'default' ||
                   (jevelin_post_option(jevelin_page_id(), 'page_layout', 'default') == 'global_default' && jevelin_option('global_page_layout') == 'default'))) :
                    $post = get_post();
                    if ($post && preg_match('/vc_row/', $post->post_content)) :
                        $class = '';
                    endif;
                endif;
            endif;
        ?>


        <?php /* Unyson Builder Empty Space Preview */
        /*if( current_user_can('administrator') &&
        function_exists( 'fw_ext_page_builder_is_builder_post' ) && fw_ext_page_builder_is_builder_post( jevelin_page_id() ) ) : ?>
            <span class="sh-unyson-frontend-test" style="opacity: 0;" title="Toogle page builder empty spaces visually">
                <i class="icon icon-eye"></i>
            </span>
        <?php endif;*/ ?>


			<div id="wrapper">
				<?php /* Option to show blog page editor content above blog */
                wp_reset_postdata();
                if (jevelin_post_option(jevelin_page_id(), 'page_blog_editor', 'off') == 'on') : ?>
					<?php if (function_exists('fw_ext_page_builder_is_builder_post') && fw_ext_page_builder_is_builder_post(jevelin_page_id())) : ?>
						<div class="blog-editor-content-container blog-fw-editor-content-container">
							<?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
						</div>
					<?php elseif (get_the_content(jevelin_page_id())) : ?>
						<div class="blog-editor-content-container">
							<div class="container">
								<?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php endif; ?>


				<div class="content-container<?php echo esc_attr($class); ?>">
				<?php
                if (is_singular('fw-portfolio')) :
                    $page_layout = jevelin_option('portfolio_single_page_layout', 'default');
                elseif (jevelin_post_option(jevelin_page_id(), 'page_layout', 'default') != 'global_default') :
                    $page_layout = jevelin_post_option(jevelin_page_id(), 'page_layout', 'default');
                else :
                    $page_layout = jevelin_option('page_layout', 'default');
                endif;

                if ($page_layout != 'full') : ?>
					<div class="container entry-content">
				<?php endif; ?>

				<?php
                    /* Inlcude white borders option HTML */
                    get_template_part('inc/templates/white_borders');
                ?>
