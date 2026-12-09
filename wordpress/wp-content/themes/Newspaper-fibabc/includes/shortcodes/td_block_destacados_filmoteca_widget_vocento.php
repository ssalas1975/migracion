<?php
/**
 * Created by Alejandro Fernández González.
 * User: afernandezg@ces.vocento.com
 * Date: 16.07.2019
 * Time: 11:22
 */

class td_block_destacados_filmoteca_widget_vocento extends td_block {

    private $internal_block_instance;

	function render($atts, $content = null) {
		$this->block_uid = td_global::td_generate_unique_id(); //update unique id on each render

		$buffy = '<!-- custom destacados_filmoteca_vocento_widget -->'; //output buffer

        $args = array(
            'before_widget' => '<div>',
            'after_widget' => '</div>',
            'before_title' => '<h2>',
            'after_title' => '</h2>'
        );

        ob_start();
        the_widget('Destacados_Filmoteca_Widget_Vocento', $atts, $args);
        $buffy .= ob_get_clean();
		return $buffy;
	}
}