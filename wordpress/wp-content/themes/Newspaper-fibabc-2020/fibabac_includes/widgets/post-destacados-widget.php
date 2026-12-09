<?php
/**
 * Script PHP para AJAX del Widget "Destacados_Widget_Vocento" cuyo JS es: "/js/filtros-widget-destacados-vocento.js"
 * Hacemos uso de nuestro HELPER - HConcursosHelper (/helpers/HConcursosHelper.php)
 *
 * @author afernandezg
 */
//cargamos loader del wp (así podremos acceder al Widget "Destacados_Widget_Vocento")
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

if( isset($_POST) && isset($_POST['secureParameter']) && $_POST['secureParameter'] == true ){

    //recogemos los datos de la request (AJAX)
    $widgetId = $_POST['widgetId'];
    $filterValue = $_POST['filterValue'];
    $postType = $_POST['postType'];
    $titleWidget = $_POST['titleWidget'];
    $pageWidget = $_POST['pageWidget'];
    $widgetName = $_POST['widgetName'];

    //seteamos la info del widget - 1
    $args = array(
        'before_widget' => '<div>', 'after_widget' => '</div>',
        'before_title' => '<h2>', 'after_title' => '</h2>'
    );

    //seteamos la info del widget - 2
    $instance = array('title' => $titleWidget, 'post_type' => $postType);

    //en este caso el widget no pinta info sino que nos devolverá el contenido
    $print = false;

    //instanciamos el widget y recogemos la respuesta HTML que nos devuelve
    if($widgetName == 'filmoteca'){
        $widgetObject = new Destacados_Filmoteca_Widget_Vocento();
    }else{
        $widgetObject = new Destacados_Widget_Vocento();
    }

    $response = $widgetObject->widget($args, $instance, $print, $pageWidget, $filterValue, $widgetId);
    echo $response;

}else{
    $response = '';
    echo $response;
}
exit;
/* /wp-content/themes/Newspaper-fibabc/fibabac_includes/widgets/post-destacados-widget.php */
