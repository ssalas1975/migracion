<?php
/**
 * Script PHP para AJAX del Widget "Widget_Fila_Cinco_Vocento" cuyo JS es: "/js/paginate-widget-fila-5-vocento.js"
 *
 * @author afernandezg
 */
//cargamos loader del wp (así podremos acceder al Widget "Widget_Vocento_Fila_Cinco")
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

if( isset($_POST) && isset($_POST['secureParameter']) && $_POST['secureParameter'] == true ){

    //recogemos los datos de la request (AJAX)
    $widgetId = $_POST['widgetId'];
    $postType = $_POST['postType'];
    $filterWidget = $_POST['filterWidget'];
    $pageWidget = $_POST['pageWidget'];

    //seteamos la info del widget - 1
    $args = array(
        'before_widget' => '<div>', 'after_widget' => '</div>',
        'before_title' => '<h2>', 'after_title' => '</h2>'
    );

    //seteamos la info del widget - 2
    $instance = array(
        'title'     => '',
        'type'      => '',
        'post_type' => $postType
    );

    //en este caso el widget no pinta info sino que nos devolverá el contenido
    $print = false;

    //instanciamos el widget y recogemos la respuesta HTML que nos devuelve
    $widgetObject = new Widget_Vocento_Fila_Cinco();

    $response = $widgetObject->widget($args, $instance, $print, $pageWidget, $filterWidget, $widgetId);
    echo $response;
}else{
    $response = '';
    echo $response;
}
exit;
