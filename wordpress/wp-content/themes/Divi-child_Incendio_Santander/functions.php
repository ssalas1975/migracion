<?php
define( 'CHILD_THEME_VERSION', '1.0.0' );

function theme_enqueue_styles()
{

    $parent_style = 'parent-style';

    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/rtl.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/editor-style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/meta-box-styles.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/css/theme-customizer-controls-styles.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/css/panel.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/google-fonts/et_google_fonts.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/shortcodes/css/shortcodes.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/epanel/shortcodes/css/shortcodes_responsive.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/advanced_options.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/jquery-ui-1.10.4.custom.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/library_menu.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/library_pages.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/magnific_popup.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/preview.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/roles_style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/style.css');
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/includes/builder/styles/widgets.css');
    wp_enqueue_script('isInViewport', get_bloginfo('stylesheet_directory') . '/js/isInViewport.js', array('jquery'), CHILD_THEME_VERSION);

    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style)
    );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');

add_action('init', 'html_page_permalink', -1);
function html_page_permalink()
{
    global $wp_rewrite;
    if (!strpos($wp_rewrite->get_page_permastruct(), '.html')) {
        $wp_rewrite->page_structure = $wp_rewrite->page_structure . '.html';
    }
}

// Si hay que añadir estilos extras
//function estilos_incendio() {
//	wp_enqueue_style( 'estiloincendio', get_stylesheet_directory_uri().'/estilo.css', false ); 
//}
//add_action( 'wp_enqueue_scripts', 'estilos_incendio' );

function scripts_incendio()
{
    if (is_page('Recorrido interactivo. 75 aniversario del incendio de Santander')) {
        wp_enqueue_script('TweenMax', get_stylesheet_directory_uri() . '/js/TweenMax.min.js', false);
        wp_enqueue_script('Jquery', get_stylesheet_directory_uri() . '/js/jquery.min.js', false);
        wp_enqueue_script('ScrollMagic', get_stylesheet_directory_uri() . '/js/ScrollMagic.js', false);
        wp_enqueue_script('animation', get_stylesheet_directory_uri() . '/js/animation.gsap.js', false);
        wp_enqueue_script('JqueryMobile', get_stylesheet_directory_uri() . '/js/jquery.mobile-1.4.5.min.js', false, '', true);
        wp_enqueue_script('App', get_stylesheet_directory_uri() . '/js/app.js', false, '', true);
        wp_enqueue_script('VocentoSVG', get_stylesheet_directory_uri() . '/js/vocento_svg.js', false, '', true);
    }
}

add_action('wp_enqueue_scripts', 'scripts_incendio');

function comscore_analytics_head()
{
?>
    <!-- Begin custom comScore -->
    <script type="text/javascript">
        voc_site = 'eldiariomontanes';
        voc_se = 'incendio';
        voc_s1 = '';
        voc_s2 = '';
        voc_s3 = '';
        voc_s4 = '';
        voc_tn = '';
        urlcorte = window.location.href.split('/');
        voc_s1 = urlcorte[3];
        if (urlcorte[3] == '') {
            voc_tn = 'portada';
        } else if (urlcorte[3] == 'temas' || urlcorte[3] == 'site-search' || urlcorte[3] == 'blogs' || urlcorte[3] == 'reglamento' || urlcorte[3] == 'contacto') {
            voc_tn = 'portadilla';
        } else if (urlcorte[4] != '') {
            if (urlcorte[4] == 'category' || urlcorte[4] == 'tags' || urlcorte[4] == 'author' || urlcorte[4] == 'Contacto') {
                voc_tn = 'portadilla';
                voc_s2 = urlcorte[4];
            } else if (urlcorte[4][0] == '?') {
                voc_tn = 'portadilla';
            } else {
                if (urlcorte[7] == '') {
                    voc_tn = 'resultados';
                    voc_s2 = 'fecha';
                } else {
                    voc_tn = '' + urlcorte[7];
                }
            }
        } else {
            voc_tn = 'portadilla';
        }
        voc_ho = '';
        voc_tc = 'blog';
        voc_ed = '';
        voc_au = '';
        voc_fep = '';
        voc_fem = '';
        voc_or = 'ext';
        voc_pr = '1';
        voc_pl = '';
        voc_pu = 'wordpress';
        voc_usrid = '';
        voc_tusr = '';
        voc_ate = '';
        var voc_ed = '';
    </script>
    <!-- End custom comScore -->

    <script type="text/javascript">
        var _gaq = _gaq || [];
        _gaq.push(['_setAccount', 'UA-7123523-1'], ['_setDomainName', 'eldiariomontanes.es'], ['_setAllowAnchor', true]);

        if (typeof analyticsStatus === 'undefined') {
            _gaq.push(['_setCampNameKey', 'ns_campaign'], ['_setCampSourceKey', 'ns_source'], ['_setCampMediumKey', 'ns_mchannel'], ['_setCampTermKey', 'inputTextoTicketing'], ['_setCampContentKey', 'ns_linkname']);
            _gaq.push(['_trackPageview']);
        } else {
            if (analyticsStatus.code == 404) {
                _gaq.push(['_trackPageview', '/error404.html?url=' + document.location.pathname + document.location.search + '&ref=' + document.referrer]);
            }
        }

        (function() {
            var ga = document.createElement('script');
            ga.type = 'text/javascript';
            ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0];
            s.parentNode.insertBefore(ga, s);
        })();
    </script>
<?php

}
add_action('wp_enqueue_scripts', 'comscore_analytics_head');

function comscore_footer()
{
?>
    <!-- Begin comScore Inline Tag 1.1302.13 / DAX 2.4 -->
    <script type="text/javascript">
        // <![CDATA[
        function udm_(e) {
            if ((typeof c7 == 'undefined') || (c7 == '')) {
                var t = "comScore=",
                    n = document,
                    r = n.cookie,
                    i = "",
                    s = "indexOf",
                    o = "substring",
                    u = "length",
                    a = 2048,
                    f, l = "&ns_",
                    c = "&",
                    h, p, d, v, m = window,
                    g = m.encodeURIComponent || escape;
                if (r[s](t) + 1)
                    for (d = 0, p = r.split(";"), v = p[u]; d < v; d++) h = p[d][s](t), h + 1 && (i = c + unescape(p[d][o](h + t[u])));
                e += l + "_t=" + +(new Date) + l + "c=" + (n.characterSet || n.defaultCharset || "") + "&c8=" + g(n.title) + i + "&c7=" + g(n.URL) + "&c9=" + g(n.referrer), e[u] > a && e[s](c) > 0 && (f = e[o](0, a - 8).lastIndexOf(c), e = (e[o](0, f) + l + "cut=" + g(e[o](f + 1)))[o](0, a)), n.images ? (h = new Image, m.ns_p || (ns_p = h), h.src = e) : n.write("<", "p", "><", 'img src="', e, '" height="1" width="1" alt="*"', "><", "/p", ">")
            } else {
                var t = "comScore=",
                    n = document,
                    r = n.cookie,
                    i = "",
                    s = "indexOf",
                    o = "substring",
                    u = "length",
                    a = 2048,
                    f, l = "&ns_",
                    c = "&",
                    h, p, d, v, m = window,
                    g = m.encodeURIComponent || escape;
                if (r[s](t) + 1)
                    for (d = 0, p = r.split(";"), v = p[u]; d < v; d++) h = p[d][s](t), h + 1 && (i = c + unescape(p[d][o](h + t[u])));
                e += l + "_t=" + +(new Date) + l + "c=" + (n.characterSet || n.defaultCharset || "") + "&c8=" + g(n.title) + i + "&c9=" + g(n.referrer), e[u] > a && e[s](c) > 0 && (f = e[o](0, a - 8).lastIndexOf(c), e = (e[o](0, f) + l + "cut=" + g(e[o](f + 1)))[o](0, a)), n.images ? (h = new Image, m.ns_p || (ns_p = h), h.src = e) : n.write("<", "p", "><", 'img src="', e, '" height="1" width="1" alt="*"', "><", "/p", ">")
            }
        };

        var voc_site = voc_site || "";
        var reVocSite = new RegExp(/\/\/pre(n)?\./);
        if (reVocSite.exec(document.location) !== null) {
            voc_site = "test-" + voc_site;
        }
        var ns_site = voc_site || "";
        var voc_se = voc_se || "";
        var voc_s1 = voc_s1 || "";
        var voc_s2 = voc_s2 || "";
        var voc_s3 = voc_s3 || "";
        var voc_s4 = voc_s4 || "";
        var voc_tn = voc_tn || "";
        var voc_tc = voc_tc || "";
        //        var voc_ed=config.getEdition()||"";
        //        voc_ed=voc_ed.replace(/bizkaia/g,"vizcaya");
        var voc_au = voc_au || "";
        var voc_or = voc_or || "";
        var voc_pr = voc_pr || "";
        var voc_fep = voc_fep || "";
        var voc_fem = voc_fem || "";
        var voc_pl = voc_pl || "";
        var voc_pu = voc_pu || "";
        var voc_usrid = "";
        if (typeof vocUserGetData == 'function') {
            voc_usrid = vocUserGetData('uid') || "";
            voc_usrid = voc_usrid || '';
            voc_usrid = voc_usrid.replace(/=/g, ".");
        }
        var voc_tusr = "";
        (typeof getUserType == 'function') ? voc_tusr = getUserType(): voc_tusr = "anonimo";
        voc_tusr = voc_tusr || "";
        var voc_usrcp = "";
        (typeof vocUserGetData == 'function') ? voc_usrcp = vocUserGetData('zip'): voc_usrcp = "";
        voc_usrcp = voc_usrcp || "";
        var voc_usrgen = "";
        (typeof vocUserGetData == 'function') ? voc_usrgen = vocUserGetData('gender'): voc_usrgen = "";
        voc_usrgen = voc_usrgen || "";
        var voc_usrag = "";
        (typeof vocUserGetData == 'function') ? voc_usrag = vocUserGetData('age'): voc_usrag = "";
        voc_usrag = voc_usrag || "";
        var voc_ate = voc_ate || "";
        var voc_idi = voc_idi || "";
        var voc_ho = 0;
        (document.referrer == ('http://' + document.domain + '/') || document.referrer == ('http://' + document.domain + '/index.html')) ? voc_ho = 1: voc_ho = 0;
        var voc_name = (voc_se != '' ? voc_se + '.' : '') + (voc_s1 != '' ? voc_s1 + '.' : '') + (voc_s2 != '' ? voc_s2 + '.' : '') + (voc_s3 != '' ? voc_s3 + '.' : '') + (voc_s4 != '' ? voc_s4 + '.' : '') + voc_tn;
        var ns_http_status = ns_http_status || "";
        var voc_adp = 0;
        var voc_usrser = "";
        (typeof vocUserGetData == 'function') ? voc_usrser = vocUserGetData('dataRegistrationService'): voc_usrser = "";
        voc_usrser = voc_usrser || "";
        var voc_usrsvs = "";
        (typeof vocUserGetData == 'function') ? voc_usrsvs = vocUserGetData('dataServicesSsoGroup'): voc_usrsvs = "";
        voc_usrsvs = voc_usrsvs || "";
        var voc_adb = 0;

        var voc_pw_pid = '';
        var voc_pw_meter = '';
        var voc_pw_count = '';
        var voc_pw_max = '';
        var voc_pw_result = '';
        var voc_pw_cookie = '';


        voc_pw_cookie = '';

        if ((typeof voc_pw_cookieMM != "undefined") && (voc_pw_cookieMM != '')) voc_pw_cookie = voc_pw_cookieMM;

        if ((typeof c7 == 'undefined') || (c7 == ''))
            udm_('http' + (document.location.href.charAt(4) == 's' ? 's://sb' : '://b') + '.scorecardresearch.com/b?c1=2&c2=7715761&ns_site=' + ns_site + '&name=' + voc_name + '&voc_site=' + voc_site + '&voc_se=' + voc_se + '&voc_s1=' + voc_s1 + '&voc_s2=' + voc_s2 + '&voc_s3=' + voc_s3 + '&voc_s4=' + voc_s4 + '&voc_tn=' + voc_tn + '&voc_ho=' + voc_ho + '&voc_tc=' + voc_tc + '&voc_ed=' + voc_ed + '&voc_au=' + voc_au + '&voc_fep=' + voc_fep + '&voc_fem=' + voc_fem + '&voc_or=' + voc_or + '&voc_pr=' + voc_pr + '&voc_pl=' + voc_pl + '&voc_pu=' + voc_pu + '&voc_usrid=' + voc_usrid + '&voc_tusr=' + voc_tusr + '&voc_ate=' + voc_ate + '&voc_idi=' + voc_idi + '&voc_usrag=' + voc_usrag + '&voc_usrcp=' + voc_usrcp + '&voc_usrgen=' + voc_usrgen + '&voc_pw_pid=' + voc_pw_pid + '&voc_pw_meter=' + voc_pw_meter + '&voc_pw_count=' + voc_pw_count + '&voc_pw_max=' + voc_pw_max + '&voc_pw_result=' + voc_pw_result + '&voc_pw_cookie=' + voc_pw_cookie + '&ns_http_status=' + ns_http_status + '&voc_adp=' + voc_adp + '&voc_usrser=' + voc_usrser + '&voc_usrsvs=' + voc_usrsvs + '&voc_adb=' + voc_adb);
        else
            udm_('http' + (document.location.href.charAt(4) == 's' ? 's://sb' : '://b') + '.scorecardresearch.com/b?c1=2&c2=7715761&ns_site=' + ns_site + '&name=' + voc_name + '&voc_site=' + voc_site + '&voc_se=' + voc_se + '&voc_s1=' + voc_s1 + '&voc_s2=' + voc_s2 + '&voc_s3=' + voc_s3 + '&voc_s4=' + voc_s4 + '&voc_tn=' + voc_tn + '&voc_ho=' + voc_ho + '&voc_tc=' + voc_tc + '&voc_ed=' + voc_ed + '&voc_au=' + voc_au + '&voc_fep=' + voc_fep + '&voc_fem=' + voc_fem + '&voc_or=' + voc_or + '&voc_pr=' + voc_pr + '&voc_pl=' + voc_pl + '&voc_pu=' + voc_pu + '&voc_usrid=' + voc_usrid + '&voc_tusr=' + voc_tusr + '&voc_ate=' + voc_ate + '&voc_idi=' + voc_idi + '&voc_usrag=' + voc_usrag + '&voc_usrcp=' + voc_usrcp + '&voc_usrgen=' + voc_usrgen + '&voc_pw_pid=' + voc_pw_pid + '&voc_pw_meter=' + voc_pw_meter + '&voc_pw_count=' + voc_pw_count + '&voc_pw_max=' + voc_pw_max + '&voc_pw_result=' + voc_pw_result + '&voc_pw_cookie=' + voc_pw_cookie + '&ns_http_status=' + ns_http_status + '&c7=' + c7 + '&voc_adp=' + voc_adp + '&voc_usrser=' + voc_usrser + '&voc_usrsvs=' + voc_usrsvs + '&voc_adb=' + voc_adb);
        // ]]>
    </script>

    <noscript>
        <p>

            <img src="//b.scorecardresearch.com/p?c1=2&amp;c2=7715761&amp;ns_site=eldiariomontanes&amp;name=&amp;voc_site=eldiariomontanes&amp;voc_se=&amp;voc_s1=&amp;voc_s2=&amp;voc_s3=&amp;voc_s4=&amp;voc_tn=&amp;voc_ho=&amp;voc_tc=&amp;voc_ed=&amp;voc_au=&amp;voc_fep=&amp;voc_fem=&amp;voc_or=&amp;voc_pr=&amp;voc_pl=&amp;voc_pu=&amp;voc_usrid=&amp;voc_tusr=&amp;voc_ate=&amp;voc_idi=&amp;voc_usrag=&amp;voc_usrcp=&amp;voc_usrgen=&amp;voc_pw_pid=&amp;voc_pw_meter=&amp;voc_pw_count=&amp;voc_pw_max=&amp;voc_pw_result=&amp;voc_pw_cookie=&amp;voc_adp=&amp;voc_usrser=&amp;voc_usrsvs=&amp;voc_adb=" height="1" width="1" alt="*">

        </p>
    </noscript>
    <!-- End comScore Inline Tag -->
    <!-- Begin comScore Inline Tag 1.1302.13 / DAX 2.4 -->
    <script type="text/javascript" src="//b.scorecardresearch.com/c2/7715761/cs.js"></script>
    <!-- End comScore Inline Tag -->

<?php
}
add_action('wp_footer', 'comscore_footer');


function creditos_footer()
{
?>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery("#footer-info").text('');
            jQuery("<p>El Diario Montañés © 2016</p>").insertAfter("#footer-info");
        });
    </script>
<?php
}
add_action('wp_footer', 'creditos_footer');

add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;

    if ($pagenow === 'edit-comments.php') {
        wp_redirect(admin_url());
        exit;
    }

    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});
