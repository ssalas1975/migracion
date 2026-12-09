<?php
/**
 * Created by Alejandro Fernández González.
 * User: afernandezg@ces.vocento.com
 * Date: 29.07.2019
 * Time: 09:05
 */

class td_block_vocento_fila_5_widget extends td_block {

    private $internal_block_instance;

	function render($atts, $content = null) {
		$this->block_uid = td_global::td_generate_unique_id(); //update unique id on each render

		$buffy = '<!-- custom vocento_widget_fila_5 -->'; //output buffer

        $args = array(
            'before_widget' => '<div>',
            'after_widget' => '</div>',
            'before_title' => '<h2>',
            'after_title' => '</h2>'
        );

        ob_start();
        the_widget('Widget_Vocento_Fila_Cinco', $atts, $args);
        $buffy .= ob_get_clean();
		return $buffy;
	}
}