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
    <script src="//code.jquery.com/jquery-2.2.4.min.js"   integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="   crossorigin="anonymous"></script>
    <script src="//cdn.rawgit.com/noelboss/featherlight/1.5.0/release/featherlight.min.js" type="text/javascript" charset="utf-8"></script>
    <link href="//cdn.rawgit.com/noelboss/featherlight/1.5.0/release/featherlight.min.css" type="text/css" rel="stylesheet" />
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/js/owl.carousel.js"></script>
    <!--<script src="<?php echo get_stylesheet_directory_uri(); ?>/js/parallax.min.js"></script>-->
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/js/spritespin.min.js"></script>
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/js/main.js"></script>

    <!--script language="javascript" type="text/javascript" src="/comun/2015/js/lazyload-min.js"></script-->
    <script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaConfig.js?site=abc&version=201508250845"></script>
    <script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaUtils.js?site=abc&version=201508250845"></script>
    <script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaVideo.js?site=abc&version=201508250845"></script>
    <script type="text/javascript" src="https://nets.vocento.com/media/v2/js/vocento.mediaOldFunctions.js?site=abc&version=201508250845"></script>
    <script>
        var mediaUtils = new Vocento.MediaUtils(jQuery, Vocento.MediaConfig, document.URL, false);
        var mediaVideo = new Vocento.MediaVideo(jQuery, Vocento.MediaConfig, mediaUtils, document.URL);
    </script>
    <!-- disabled video plugins-->
    <script>
        pluginsVideoEnabled =  {
            "embedcodes": false
            ,"socialshare": false
            ,"relatedvideos": false
            ,"endscreencountdown": false
        };
    </script>

    <script>
        jQuery(document).ready(function() {
            concursoID = jQuery("#idConcurso").val();
            candidatoID = jQuery("#idPosicion").val();

            // URL API Concursos : urlAPIconcursos_pre / urlAPIconcursos_pro
            urlAPIconcursos = urlAPIconcursos_pro;

            // BEGIN - Votar coche detalle
            jQuery("#btn-votar-detail").one("click",function() {
                votarCoche();
            });
            // END - Votar coche detalle

            // BEGIN - Marcado tabla candidatos
            if(concursoID != 'undefined' && concursoID !== undefined) {
                $.getJSON(urlAPIconcursos + "contest/questions/" + concursoID + "/json", function (data) {
                    if (data) {
                        jQuery('.coche-candidato').find('.botonera').each(function () {
                            var titulo = jQuery(this).prev('.coche-nombre').find('.candidato-titulo').text();
                            for (i = 0; i < data[0].options.length; i++) {
                                if (titulo == data[0].options[i].name) {
                                    jQuery(this).find('span.btn-votar').attr('id', 'candidato-' + data[0].options[i].id);
                                }
                            }
                        });
                    } else {
                        console.log('Error questions 1');
                    }
                }).fail(function () {
                    console.log('Error questions 2');
                });
            }
            // END - Marcado tabla candidatos

            // BEGIN - Votaciones modulo candidatos
            jQuery(".row-candidatos .botonera .btn-votar").click(function(e) {
                id = e.target;
                idC = id.id.split('-');
                candidatoID = idC[1];
                votarCoche();
            });
            // END - Votaciones modulo candidatos

            // BEGIN - Compartir
            jQuery(".ico-instagram").hide();

            jQuery(".ico-facebook").click(function() {
                window.open("http://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink($post->ID)); ?>&t=" + encodeURIComponent($('meta[property="og:title"]').attr('content')) + "", "", "toolbar=0, status=0, width=900, height=500");
            });
            jQuery(".ico-twitter").click(function() {
                window.open("https://twitter.com/intent/tweet?text=" + encodeURIComponent($('meta[name="twitter:title"]').attr('content').substring(0, 116)) + "&url=<?php echo urlencode(get_permalink($post->ID)); ?>&via=abc_motor", "", "toolbar=0, status=0, width=650, height=360");

            });
            jQuery(".ico-mail").click(function() {
                window.location.href = "mailto:?subject=Coche del Año 2018&body=" + encodeURIComponent($('meta[property="og:title"]').attr('content')) + " - <?php echo urlencode(get_permalink($post->ID)); ?>";
            });
            // END - Compartir

            // BEGIN - compartir Whatsapp
            var isMobile = {
                Android: function() {
                    return navigator.userAgent.match(/Android/i);
                },
                BlackBerry: function() {
                    return navigator.userAgent.match(/BlackBerry/i);
                },
                iOS: function() {
                    return navigator.userAgent.match(/iPhone|iPad|iPod/i);
                },
                Opera: function() {
                    return navigator.userAgent.match(/Opera Mini/i);
                },
                Windows: function() {
                    return navigator.userAgent.match(/IEMobile/i);
                },
                any: function() {
                    return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
                }
            };

            jQuery(".ico-whatsapp").click(function() {
                if( isMobile.any() ) {
                    var text = "<?php the_title(); ?>";
                    var url = "<?php urlencode(the_permalink()); ?>";
                    var message = encodeURIComponent(text) + " - " + encodeURIComponent(url);
                    var whatsapp_url = "whatsapp://send?text=" + message;
                    window.location.href = whatsapp_url;
                }
            });
            // END - compartir Whatsapp

            // BEGIN - Accordion del tabla jurado
            var acc = document.getElementsByClassName("accordion");
            var i;

            for (i = 0; i < acc.length; i++) {
                acc[i].onclick = function() {
                    this.classList.toggle("active");
                    var panel = this.nextElementSibling;
                    if (panel.style.maxHeight){
                        panel.style.maxHeight = null;
                    } else {
                        panel.style.maxHeight = panel.scrollHeight + "px";
                    }
                }
            }
            // END - Accordion del tabla jurado
        });
    </script>

    <script>
        window.vocento = {
            site: {
                env: 'pro',
                group: 'abc',
                subdomain: 'www',
                tlddomain:  'abc.es',
                media: 'abc'
            }
        };
    </script>

    <!-- TAGGING VOC -->
    <script type="text/javascript">
        var voc_site = 'abc-es';
        var voc_ed = 'nacional';
        var voc_ate = 'no';
        var voc_se = 'motor';
        var voc_s1 = 'coche-ano';
        var voc_s2 = 'microsite';
        <?php
        $s3 = '';
        $voc_tn = 'portadilla';
        $voc_tc = 'portadilla';
        $slug = $post->post_name;
        if($slug == 'premio-46a-edicion') {
            $s3 = '';
        }elseif($slug == 'coches-del-anyo'){
            $s3 = 'premiados';
        }elseif($slug == 'politica-de-privacidad'){
            $s3 = 'privacidad';
        }elseif($slug == 'votar' || $slug == 'candidatos' || $slug == 'votar' || $slug == 'comparador' || $slug == 'contacto' || $slug == 'bases' || $slug == 'jurado'){
            $s3 = $slug;
        }else{
            $s3 = 'candidatos';
            $voc_tn = $slug;
            $voc_tc = 'ficha';
        }
        ?>
        var voc_s3 = '<?php echo $s3; ?>';
        var voc_s4 = '';
        var voc_tc = '<?php echo $voc_tc; ?>';
        var voc_tcnew = '<?php echo $voc_tc; ?>';
        var voc_or = '';
        var voc_pl = 'm-responsive';
        var voc_pu = 'wordpress';
        var voc_idi = 'es';
        var voc_tn = '<?php echo $voc_tn; ?>';
        var voc_fep = '<?php echo get_the_time("YmdHis"); ?>';
        var voc_fem = '<?php echo get_the_modified_time("YmdHis"); ?>';
        var voc_au = '';
        var voc_pr = 1;
        var dataLayer = [{
            'Site': 'abc-es',
            'Seccion': 'motor',
            'Subseccion': 'coche-ano',
            'Canal': 'microsite',
            'Blog': '',
            'Servicio': 'motor',
            'Sub-Servicio': '',
            'Tipo': 'portada'
        }];
    </script>
    <!-- FIN TAGGING VOC -->

    <!-- VOONTO VTM -->
    <script src="//static.vocstatic.com/voonto2/latest/voonto.js " data-cmp="true"></script>
    <script src="//static.vocstatic.com/tag-manager/latest/vtm.js"
            data-property-id="12ba40949f01152135ce95bd263f72f7d5ecfddd"
            data-legacy-krux="qsba75l5v"
            data-legacy-comscore="7715761">
    </script>
    <script>
        TagManager.ready.then(function() {
            TagManager.set({
                seccion: voc_se,
                subseccion1: voc_s1,
                subseccion2: voc_s2,
                subseccion3: voc_s3,
                subseccion4: voc_s4,
                titular: voc_tn,
                tipoDominio: voc_pr,
                edicion: voc_ed,
                tipoContenido: voc_tc,
                tipoContenidoA: voc_tcnew,
                plataformaContenido: voc_pl,
                sistemaPublicacion: voc_pu,
                fechaPrimeraPublicacion: voc_fep,
                fechaModificacion: voc_fem,
                idioma: voc_idi,
                firmaAutor: voc_au,
                origenContenido: voc_or
            });
            /** titular */
            if (voc_tn.indexOf(".") > -1) {
                TagManager.set({titular:window.voc_tn.substring(0, voc_tn.indexOf("."))});
            } else {
                TagManager.set({titular:voc_tn});
            }

            TagManager.track();
        });
    </script>
    <!-- FIN VOONTO VTM -->
</head>

<body <?php body_class(); ?>>
<!-- AÑADIR ANALÍTICA, COMSCORE Y GOOGLE TAGMANAGER -->
<!-- COMSCORE -->
<noscript>
    <p><img src="https://sb.scorecardresearch.com/p?c1=2&c2=7715761&cv=2.0&cj=1&ns_site=abc-es&voc_site=abc-es&amp;voc_se=&amp;voc_s1=&amp;voc_s2=&amp;voc_s3=&amp;voc_s4=&amp;voc_tn=&amp;voc_ho=&amp;voc_tc=&amp;voc_tcnew=&amp;voc_ed=&amp;voc_au=&amp;voc_fep=&amp;voc_fem=&amp;voc_or=&amp;voc_pr=&amp;voc_pl=&amp;voc_pu=&amp;voc_usrid=&amp;voc_tusr=&amp;voc_ate=&amp;voc_usrag=&amp;voc_usrcp=&amp;voc_usrgen=&amp;" /></p>
</noscript>
<div id="estadisticas"></div>
<!-- ADOBE -->
<noscript><img src="https://vocento.d3.omtrdc.net/b/ss/vocabces,voces/1/G.4--NS/1111111?pageName=&g= " width="1" height="1" border="0" /></noscript>
<!-- GOOGLE TAGMANAGER -->
<noscript><iframe src="//www.googletagmanager.com/ns.html?id=GTM-TMXBMF" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<script>
    (function(w,d,s,l,i){w[l]=w[l]||[];var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='//www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TMXBMF');
</script>
<!-- FIN AÑADIR ANALÍTICA, COMSCORE Y TAGMANAGER -->
<div id="widget-container-head">
    <?php dynamic_sidebar( 'sidebar-head' ); ?>
</div>
<div id="sidebar_patrocinadores_top">
    <?php dynamic_sidebar( 'sidebar-very-top' ); ?>
</div>

<script>
    /**
     *  Para usuario ya REGISTRADO Y LOGUEADO en el sitio actual.
     **/
    Voonto.getInstance().when('vocuser:accountsondataready').then(function (account) {

        var authenticated = false;
        var gigyaEvent = account.responseAccountsOnDataReady;
        profile = gigyaEvent.profile;
        data = gigyaEvent.data;

        if (0 == gigyaEvent.errorCode) {
            authenticated = (gigyaEvent.UID && gigyaEvent.UID != '');
        }
        if (authenticated) {
            userProfile = profile;
            userData = data;
        }
        Voonto.getInstance().when('vocuser:userdata').then(comprobarUsuarioVotacion);
    });

    // BEGIN - Preseteo Custom Service
    jQuery(document).ready(function() {
        Voonto.getInstance().when('vocuser:ready').then(function (gigyaUX) {
            if (typeof gigyaUX !== 'undefined' && gigyaUX.getUserType() !== 'anonimo') {
                var urlReferer = document.referrer;
                if (urlReferer.includes("login/login.html")){
                    gigyaUX.sendCustomerService("140", "coche_anno");
                }
            }
            jQuery(".registration-link").on("click", function (ev) {
                if (gigyaUX.getUserType() === 'anonimo') {
                    gigyaUX.updateCustomerServiceInCookieVocUser("140", "coche_anno");
                    gigyaUX.showRegistration();
                }
            });
            jQuery(".login-link").on("click", function (ev) {
                if (gigyaUX.getUserType() === 'anonimo') {
                    gigyaUX.updateCustomerServiceInCookieVocUser("140", "coche_anno");
                    gigyaUX.showLogin();
                }
            });
        });
    });

</script>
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
        <div id="header-user-info" class="login-link" style="cursor:pointer;">
            <img class="gigya-user-thumbnail avatar">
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