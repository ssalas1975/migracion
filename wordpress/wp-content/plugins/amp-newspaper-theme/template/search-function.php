<?php
// 46. search search search everywhere #615
add_action('pre_amp_render_post','ampforwp_search_related_functions1',12);
function ampforwp_search_related_functions1(){
	global $redux_builder_amp;
	if ( $redux_builder_amp['amp-design-selector'] == 1 ||
	     $redux_builder_amp['amp-design-selector'] == 2 ||
	     $redux_builder_amp['amp-design-selector'] == 3 ) {

				add_filter( 'amp_post_template_data', 'ampforwp_add_lightbox_and_form_scripts1');
				add_action('ampforwp_search_form1','ampforwp_the_search_form1');
	}
}

add_action('ampforwp_global_after_footer','ampforwp_lightbox_html_output1');
function ampforwp_lightbox_html_output1() {
	if ( is_search_enabled_in_ampforwp() ) {
	  global $redux_builder_amp;
		if( $redux_builder_amp['amp-design-1-search-feature'] ||
		    $redux_builder_amp['amp-design-2-search-feature'] ||
		    $redux_builder_amp['amp-design-3-search-feature'] ) { ?>

						<amp-lightbox id="search-icon" layout="nodisplay"  >
							<div class="background"></div>
						    <?php do_action('ampforwp_search_form1'); ?>
						    <button on="tap:search-icon.close" class="closebutton">X</button>
						    <i class="icono-cross"></i>
						</amp-lightbox>
<?php }
	}
}

add_action( 'ampforwp_header_search' , 'ampforwp_search_button_html_output1' );
function ampforwp_search_button_html_output1(){
	if ( is_search_enabled_in_ampforwp1() ) {
	 global $redux_builder_amp;
	 if( $redux_builder_amp['amp-design-1-search-feature'] ||
	     $redux_builder_amp['amp-design-2-search-feature'] ||
			 $redux_builder_amp['amp-design-3-search-feature'] ) { ?>
        <div class="searchmenu">
					<button on="tap:search-icon">
						<i class="icono-search"></i>
					</button>
				</div>
   <?php }
 	}
}

function ampforwp_add_lightbox_and_form_scripts1( $data ) {
	if ( is_search_enabled_in_ampforwp1() ) {
		global $redux_builder_amp;
		// Add Scripts only when Search is Enabled
		if( $redux_builder_amp['amp-design-1-search-feature'] ||
		    $redux_builder_amp['amp-design-2-search-feature'] ||
		    $redux_builder_amp['amp-design-3-search-feature'] ) {
					if ( empty( $data['amp_component_scripts']['amp-lightbox'] ) ) {
						$data['amp_component_scripts']['amp-lightbox'] = 'https://cdn.ampproject.org/v0/amp-lightbox-0.1.js';
					}
					if ( empty( $data['amp_component_scripts']['amp-form'] ) ) {
						$data['amp_component_scripts']['amp-form'] = 'https://cdn.ampproject.org/v0/amp-form-0.1.js';
					}
		}
	}
	return $data;
}

function ampforwp_the_search_form1() {
    echo ampforwp_get_search_form1();
}
function ampforwp_get_search_form1() {
	if ( is_search_enabled_in_ampforwp1() ) {
		global $redux_builder_amp;
		$action_url = '';
		//$label = ampforwp_translation(isset($redux_builder_amp['ampforwp-search-label']), 'Type your search query and hit enter');
        $label = 'Escribe tu búsqueda';
		$action_url = esc_url( get_bloginfo('url').'/novena-edicion/listados/' );
		$action_url = preg_replace('#^http?:#', '', $action_url);
		//$placeholder1 = ampforwp_translation($redux_builder_amp['ampforwp-search-placeholder'], 'Type Here' );
        $placeholder1 = 'Buscar por título o director ...';

	    $form = '
	    <form role="search" method="get" id="searchform" class="searchform" target="_top" action="' . $action_url  .'">
        <div class="search-form">
        <label class="screen-reader-text" for="texto">' . $label . '</label>
        <span> '.$placeholder1.'</span>
        <input type="text"  value="' . get_search_query() . '" name="texto" id="s" />
        <span>
            <a class="advanced-search-link" href="'.$action_url.'" >Búsqueda avanzada &gt;</a>
        </span>
        <input type="submit" id="searchsubmit" value="'.$action_url.'" />
        </div>
        </form>';
	    return $form;
		}
}

if( !function_exists( 'is_search_enabled_in_ampforwp1' ) ) {
	function is_search_enabled_in_ampforwp1() {
		global $redux_builder_amp;
		if( ( $redux_builder_amp['amp-design-selector']==1 && $redux_builder_amp['amp-design-1-search-feature'] ) ||
	 			(	$redux_builder_amp['amp-design-selector']==2 && $redux_builder_amp['amp-design-2-search-feature'] ) ||
				(	$redux_builder_amp['amp-design-selector']==3 && $redux_builder_amp['amp-design-3-search-feature'] ) ) {
					return true;
				}
			return false;
	}
}

// For comments numbers 
function ampforwp_custom_theme_get_comments( $post_id ) {
	$comments_count = ''; 
  	$comments_count = wp_count_comments($post_id );
  	return $comments_count->approved ;
} 
function ampforwp_custom_theme_the_comments($post_id){
  	echo ampforwp_custom_theme_get_comments($post_id);
}