<?php

require_once __DIR__.'/filtros-listado-widget.php';

function register_custom_widgets() {
    register_widget('Filtros_Busqueda_Widget');
}

add_action('widgets_init', 'register_custom_widgets');


require_once __DIR__.'/vocento-widget.php';
require_once __DIR__.'/palmares-widget.php';
require_once __DIR__.'/finalistas-widget.php';
require_once __DIR__.'/destacados-widget.php';
require_once __DIR__.'/destacados-filmoteca-widget.php';
require_once __DIR__.'/vocento-widget-fila-5.php';
require_once __DIR__.'/videoplayer-widget.php';

function register_custom_widgets_vocento() {
    register_widget('Widget_Vocento');
    register_widget('Widget_Palmares');
    register_widget('Widget_Finalistas');
    register_widget('Destacados_Widget_Vocento');
    register_widget('Destacados_Filmoteca_Widget_Vocento');
    register_widget('Widget_Vocento_Fila_Cinco');
    register_widget('Widget_Videoplayer');
}

add_action('widgets_init', 'register_custom_widgets_vocento');
