<?php
$options = array(
    'premio' => array(
        'label'   => __('Premio', 'mejor-coche'),
        'desc'    => __('Premio sobre el que mostrar candidatos', 'mejor-coche'),
        'type'    => 'select',
        'choices' => jevelin_vcsc_unyson_get_options_2()
    ),
    'listtitle'   => array(
				'label' => esc_html__( 'Título del listado', 'mejor-coche' ),
				'desc' => esc_html__( 'Título del listado', 'mejor-coche' ),
				'type'  => 'text',
				'value' => ''
		),
    'columgrid' => array(
				'label' => esc_html__('Columnas (Grid)', 'mejor-coche'),
				'desc' => esc_html__( 'Selecciona el número de elementos por fila en desktop.', 'mejor-coche' ),
				'type'  => 'select',
				'value' => 'notice',
				'choices' => array(
					'1' => esc_html__( '1 columna', 'mejor-coche' ),
					'2' => esc_html__( '2 columna', 'mejor-coche' ),
					'3' => esc_html__( '3 columna', 'mejor-coche' ),
					'4' => esc_html__( '4 columna', 'mejor-coche' ),
					'5' => esc_html__( '5 columna', 'mejor-coche' ),
				)
		),




);

// Título del listado

// Columnas (Grid)
// Selecciona el número de elementos por fila en desktop.


function jevelin_vcsc_unyson_get_options_2(){
    $premios = jevelin_vcsc_get_premios_taxonomy();
    $options  = [];
    foreach ($premios as $premio){
        $options[$premio->term_id] = $premio->name;
    }
    return $options;
}
