<?php


/** Set ABSPATH for execution */
define( 'ABSPATH', dirname(dirname(__FILE__)) . '/' );
define( 'WPINC', 'wp-includes' );


/**
 * @ignore
 */
function add_filter() {}

/**
 * @ignore
 */
function esc_attr($str) {return $str;}

/**
 * @ignore
 */
function apply_filters() {}

/**
 * @ignore
 */
function get_option() {}

/**
 * @ignore
 */
function is_lighttpd_before_150() {}

/**
 * @ignore
 */
function add_action() {}

/**
 * @ignore
 */
function did_action() {}

/**
 * @ignore
 */
function do_action_ref_array() {}

/**
 * @ignore
 */
function get_bloginfo() {}

/**
 * @ignore
 */
function is_admin() {return true;}

/**
 * @ignore
 */
function site_url() {}

/**
 * @ignore
 */
function admin_url() {}

/**
 * @ignore
 */
function home_url() {}

/**
 * @ignore
 */
function includes_url() {}

/**
 * @ignore
 */
function wp_guess_url() {}

if ( ! function_exists( 'json_encode' ) ) :
/**
 * @ignore
 */
function json_encode() {}
endif;



/* Convert hexdec color string to rgb(a) string */
 
function hex2rgba($color, $opacity = false) {
 
	$default = 'rgb(0,0,0)';
 
	//Return default if no color provided
	if(empty($color))
          return $default; 
 
	//Sanitize $color if "#" is provided 
        if ($color[0] == '#' ) {
        	$color = substr( $color, 1 );
        }
 
        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
                $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
                $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
                return $default;
        }
 
        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);
 
        //Check if opacity is set(rgba or rgb)
        if($opacity){
        	if(abs($opacity) > 1)
        		$opacity = 1.0;
        	$output = 'rgba('.implode(",",$rgb).','.$opacity.')';
        } else {
        	$output = 'rgb('.implode(",",$rgb).')';
        }
 
        //Return rgb(a) color string
        return $output;
}
$orange = $_GET['orng'];
$blue = $_GET['blu'];
$light_blue = $_GET['lblu'];

ob_start(); ?>

/* Orange color */

.theme-bg,
.light-btn,
.light-btn:hover,
.dark-btn:hover,
.main-menu .navbar-collapse > ul > li:hover > a,
.main-menu .navbar-collapse > ul > li.current > a,
.main-menu .navbar-collapse > ul > li.current-menu-item > a,
.main-menu .navbar-collapse > ul > li > ul,
.main-menu .navbar-collapse > ul > li > ul > li > ul,
.default-btn.orange,
.download-btn:hover,
.schedule-box .tab-buttons .tab-btn.active,
.schedule-box .tab-buttons .tab-btn:hover,
.schedule-box .hour-box.active-box:before,
.schedule-box .hour-box .theme-btn,
.latest-posts,
.latest-posts .post .post-title:after,
.latest-posts .post .post-image .theme-btn:before,
.check-listing li:hover:before,
.feature-listing .btn-style-one:before,
.check-listing .btn-style-one:before,
.team-section .team-member .social-links a,
.price-plans .table-inner:before,
.price-plans .read-more,
.intro-section .btn-style-one:before,
.main-footer .footer-upper .newsletter-widget button,
.counter-section .btn-style-one:before,
.sponsors,
.two-column-fluid .content-side,
.two-column-fluid .image-side .theme-btn:before,
.our-experience .exp-meter,
.two-column.with-fact-counter .image-side:before,
.contact-section .contact-form button,
.scroll-to-top:hover,
.pagination > li > a, .pagination > li > span,
.reply:hover,
.comment-area button:hover,
.comment-area input[type="submit"]:hover,
.faq .faq-content .faq-search input[type=button],
.main-menu .navbar-collapse > ul > li.current-menu-parent > a{

	background-color: #<?php echo $orange; ?>;
}

.theme-color,
.schedule-box .tab-buttons .tab-btn,
.schedule-box .hour-box .toggle-btn h3:after,
.schedule-box .hour-box .professional .info .prof-occup,
.latest-posts .post:hover .post-title a,
.check-listing li:before,
.team-section .team-member .member-title .occupation,
.team-section .team-member .read-more:hover,
.price-plans .list li:before,
.main-footer .footer-upper a:hover,
.main-footer .footer-upper .links li a:before,
.main-footer .footer-upper .links li a:hover,
.main-footer .footer-lower .footer-nav li:hover a,
.main-footer .footer-lower .footer-nav li.current a,
.main-footer .footer-lower .footer-nav li.current-menu-item a,
.counter-section .countdown .counter-column,
.testimonials-area .testimonial-author .occupation,
.our-experience .exp-meter .exp-count,
.contact-section .contact-info a:hover,
.post-item h2:hover, .post-item h2 a:hover,
.blog-area .posted-date,
.sidebar .widget h3:hover,
.sidebar .widget h3 a:hover,
.post .post-content h1:hover,.comments h1:hover,.page .post-content h1:hover,
.post .post-content h2:hover,.comments h2:hover,.page .post-content h2:hover,
.post .post-content h3:hover,.comments h3:hover,.page .post-content h3:hover,
.post .post-content h4:hover,.comments h4:hover,.page .post-content h4:hover,
.post .post-content h5:hover,.comments h5:hover,.page .post-content h5:hover,
.post .post-content h6:hover,.comments h6:hover,.page .post-content h6:hover{
	color: #<?php echo $orange; ?>;
}

.schedule-box .tab-buttons .tab-btn.active,
.schedule-box .tab-buttons .tab-btn:hover,
.schedule-box .hour-box.active-box .circle,
.check-listing li:hover:before,
.team-section .team-member .inner:hover,
.slide-item:hover .testimonial-content,
.slide-item:hover .testimonial-content .curve:after,
.contact-section .map-area,
.comment-area input[type="text"], .comment-area input[type="phone"], .comment-area textarea, .comment-area input[type="email"],
.download-btn:hover{
	border-color: #<?php echo $orange; ?>;
}

.schedule-box .tab-buttons .tab-btn .curve:after,
.testimonials-area .testimonial-content{
	border-top-color:#<?php echo $orange; ?>;
}
.style-two .schedule-box .tab-buttons .tab-btn .curve:after{
	border-left-color:#<?php echo $orange; ?>;
}

/* Blue color */

.hvr-fade:hover, .hvr-fade:focus, .hvr-fade:active,
.hvr-back-pulse:hover, .hvr-back-pulse:focus, .hvr-back-pulse:active,
.hvr-sweep-to-right:before,
.hvr-sweep-to-left:before,
.hvr-sweep-to-bottom:before,
.hvr-sweep-to-top:before,
.hvr-bounce-to-right:before,
.hvr-bounce-to-left:before,
.hvr-bounce-to-bottom:before,
.hvr-bounce-to-top:before,
.hvr-radial-out:before,
.hvr-radial-in,
.hvr-rectangle-in,
.hvr-rectangle-out:before,
.hvr-shutter-in-horizontal,
.hvr-shutter-out-horizontal:before,
.hvr-shutter-in-vertical,
.hvr-shutter-out-vertical:before,
.hvr-underline-from-left:before,
.hvr-underline-from-center:before,
.hvr-underline-from-right:before,
.hvr-overline-from-left:before,
.hvr-overline-from-center:before,
.hvr-overline-from-right:before,
.hvr-underline-reveal:before,
.hvr-overline-reveal:before,
.hvr-bounce-to-left::before
{

	background-color: #<?php echo $blue; ?> !important;
}

header .ownmenu ul.dropdown li a:hover, .sub-nav li i, footer .links a:hover
{
	color: #<?php echo $blue; ?>;

}
.hvr-reveal:before{
	border-color: #<?php echo $blue; ?>;
}
.hvr-border-fade:hover, .hvr-border-fade:focus, .hvr-border-fade:active{
	box-shadow: inset 0 0 0 4px #<?php echo $blue; ?>, 0 0 1px rgba(0, 0, 0, 0);
  /* Hack to improve aliasing on mobile/tablet devices */
}

/* Light Blue Color*/

.btn-style-one,
.default-btn.blue,
.latest-posts .post .more:before,
.intro-section,
.intro-section:before,
.sponsors.style-two:before
{

	background-color: #<?php echo $light_blue; ?>;
}
.latest-posts .post .desc .info,
.team-section .team-member .read-more,
.default-section .text-column .read-more 
{
	color: #<?php echo $light_blue; ?>;

}

<?php 

$out = ob_get_clean();
$expires_offset = 31536000; // 1 year
header('Content-Type: text/css; charset=UTF-8');
header('Expires: ' . gmdate( "D, d M Y H:i:s", time() + $expires_offset ) . ' GMT');
header("Cache-Control: public, max-age=$expires_offset");
header('Vary: Accept-Encoding'); // Handle proxies
header('Content-Encoding: gzip');

echo gzencode($out);
exit;