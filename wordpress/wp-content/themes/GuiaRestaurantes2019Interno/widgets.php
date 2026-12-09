<?php
include_once('widgets/slider.php');
include_once('widgets/ad.php');
include_once('widgets/grid.php');
include_once('widgets/suscribe.php');
include_once('widgets/masvisto.php');
include_once('widgets/mas-valorado.php');
include_once('widgets/blogs.php');
include_once('widgets/custom_links.php');
//include_once('widgets/about-author.php');
//include_once('widgets/about-blog.php');
//include_once('widgets/lomas-tabs.php');
//include_once('widgets/tag-cloud.php');

//include_once('widgets/phpcode.php');
add_action( 'widgets_init', array ( 'Guia_Slider', 'register' ),1 );
add_action( 'widgets_init', array ( 'Guia_Ads', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_Grid', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_Subscribe', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_MasVisto', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_Blogs', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_MasValorado', 'register' ) ,1);
add_action( 'widgets_init', array ( 'Guia_Custom_Links', 'register' ) ,1);
//add_action( 'widgets_init', array ( 'guiarestaurantes_AboutAuthor', 'register' ),1 );
//add_action( 'widgets_init', array ( 'guiarestaurantes_AboutBlog', 'register' ),1 );
//add_action( 'widgets_init', array ( 'guiarestaurantes_BlogTags', 'register' ) ,1);
//add_action( 'widgets_init', array ( 'guiarestaurantes_LoMasTabs', 'register' ) ,1);

//add_action( 'widgets_init', array ( 'guiarestaurantes_PHPCode', 'register' ) ,1);


?>