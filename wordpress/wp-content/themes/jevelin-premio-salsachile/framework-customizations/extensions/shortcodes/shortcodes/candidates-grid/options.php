<?php
$options = array(
    'premio' => array(
        'label'   => __('Premio', 'salsa-chiles'),
        'desc'    => __('Premio sobre el que mostrar candidatos', 'salsa-chiles'),
        'type'    => 'select',
        'choices' => jevelin_vcsc_unyson_get_options()
    )
);


function jevelin_vcsc_unyson_get_options(){
    $premios = jevelin_vcsc_get_premios_taxonomy();
    $options  = [];
    foreach ($premios as $premio){
        $options[$premio->term_id] = $premio->name;
    }
    return $options;
}


