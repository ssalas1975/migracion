<?php
/**
 * Clase para la actualizacion del campo "brightcove_views" de un video
 * @author afernandezg@ces.vocento.com
 *
 * Se ejecuta mediante los crons de WP:
 * hook_name: 'wp_fibabc_update_views_from_brightcove'
 * hook_function: 'wp_cron_fibabc_update_views_from_brightcove'
 */

/* LO DEJAREMOS COMENTADO HASTA QUE SE HABILITE SU USO EN WP-CRON (ESTO SOLO SIRVE PARA EJECUTARLO POR URL CON EL NAVEGADOR) */

//if( (isset($_GET['access'])) && ($_GET['access'] == 'vocento') && (isset($_GET['post_type'])) && (isset($_GET['anio'])) && (!empty($_GET['anio']))  ){
//if( (isset($_GET)) && (isset($_GET['access'])) && ($_GET['access'] == 'vocento') ){
    //require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
//}


if( (isset($argv)) && (isset($argv[1]))  ){
    $accesParam = $argv[1];
    if($accesParam == 'vocento'){
        require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
    }
}else{
    if( (isset($_GET)) && (isset($_GET['access'])) && ($_GET['access'] == 'vocento') ){
        require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
    }
}



class UpdateBCViewsField {
    private $postType = '';
    private $anio = '';

    /**
     * Constructor de la clase
     * @param string $postType
     * @param string $anio
     */
    public function __construct($postType, $anio) {
        $this->postType = $postType;
        $this->anio = $anio;
    }


    /**
     * Obtiene el postType de un video/post
     * @return string Post Type Name
     */
    private function getPostType() {
        return $this->postType;
    }

    /**
     * Obtiene el año de la llamada
     * @return string Año
     */
    private function getAnio() {
        return $this->anio;
    }



    /**
     * Obtiene las views de los videos que recibe
     * @param string $videoIdString - (Ejemplo: 123, 456, 789, ...)
     * @param int $limit (Es necesario enviar el numero de videos ya que el helper de BC por defecto lo pone a "10" si no se envia)
     * @return array
     */
    public function getBCViews($videoIdString, $limit){
        //echo 'getBCViews()---->' .  $videoIdString;
        $jsonResponse = getAnalyticsBC($videoIdString, $limit);
        return $jsonResponse;
    }


    /**
     * Actualiza el campo "brightcove_views" de los videos/posts que recibe
     * @param array $jsonResponse
     * @param string $postType
     * @return boolean
     */
    public function updateFieldInPosts($jsonResponse, $postType, $anio){

        $htmldebug = '';
//        echo 'JSON_RESPONSE:';
//        echo '<pre>';
//        $htmldebug .= print_r($jsonResponse, true);
//        $htmldebug .= print_r($postType, true);
//        $htmldebug .= print_r($anio, true);
//        echo '</pre>';

        //comprobamos la respuesta de BC
        if( (isset($jsonResponse['items'])) && (is_array($jsonResponse['items']))  && (!empty($jsonResponse['items'])) ){

            //iteramos sobre la respuesta de BC
            for ($i = 0; $i < count($jsonResponse['items']); $i++) {

                $videoID = $jsonResponse['items'][$i]['video'];
                $viewsValue = $jsonResponse['items'][$i]['video_view'];

                if( (isset($videoID)) && (!empty($videoID)) && (isset($viewsValue)) && (!empty($viewsValue)) ){
                    $args = array(
                        'posts_per_page' => -1,
                        'post_type' => $postType,
                        'post_status' => 'publish',
                        'meta_query' => array(
                            'relation' => 'AND',
                            array(
                                'key' => 'brightcove_id',
                                'value' => $videoID,
                                'compare' => '='
                            ),
                            array(
                                'key' => 'anio_concurso',
                                'value' => $anio,
                                'compare' => '='
                            )
                        )
                    );
                    $queryAux = new WP_Query($args);
                    if ($queryAux->have_posts()) {

                        $countPosts = $queryAux->post_count;
                        // brightcove_id deberia ser unico...lo comprobamos para actualizar solo un video... en caso de haber más no lo tocamos
                        if( $countPosts == 1){
                            while ($queryAux->have_posts()) {
                                $queryAux->the_post();
                                $postId = get_the_ID();

                                //SOLO PARA DEBUG
                                $postBcId = get_post_meta($postId, 'brightcove_id', true);
//                                echo '<br/>ACTUALIZAMOS EL POST ' . $postId . ' CON BC=' .  $postBcId . ' CON EL VALOR DE VIEWS=' . $viewsValue;

                                $htmldebug .= '<br/>ACTUALIZAMOS EL POST ' . $postId . ' CON BC=' .  $postBcId . ' CON EL VALOR DE VIEWS=' . $viewsValue;

                                update_post_meta($postId, 'brightcove_views', $viewsValue);
                            }
                        }
                        wp_reset_postdata();
                    }
                }
            }

//            var_dump($htmldebug);
//            wp_mail('afernandezg@ces.vocento.com', 'titulo', 'mensaje:' . $htmldebug);

            return true;
        }else{
            return false;
        }
    }


    /**
     * Genera el string con los ids de los videos/post para enviarlos a updateFieldInPosts()
     * Realiza la obtención de datos de BC mediante $videoIdString, $count
     * @return boolean
     */
    public function updateBCViewsField() {

        $postType = $this->getPostType();
        $anio = $this->getAnio();

//        echo '<!-- updateBCViewsField:';
//        var_dump($postType);
//        var_dump($anio);
//        echo ' -->';

        if (!$postType) {
            return false;
        }
        if (!$anio) {
            return false;
        }

        $args = array(
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'post_type' => array($postType),
            'meta_query' => array(
                'key' => 'anio_concurso',
                'value' => $anio,
                'compare' => '='
            )
        );

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) {

            $count = $query->post_count;
            $videoIdString = ''; //concatenaremos aqui los brightcove_id de los videos/posts obtenidos

            while ($query->have_posts()) {

                $query->the_post();

                $postId = get_the_ID();
                $brightCoveId = get_post_meta($postId, 'brightcove_id', true);

                $videoIdString .= $brightCoveId . ',';
            }
            wp_reset_postdata();

            $videoIdString = substr(trim($videoIdString), 0, -1);

            $json = $this->getBCViews($videoIdString, $count);
//
//            echo '<!-- JSON-getBCViews:';
//            var_dump($videoIdString);
//            var_dump($postType);
//            var_dump($anio);
//            var_dump($json);
//            echo ' -->';

            if( (empty($json)) ){
                return false;
            }

            $this->updateFieldInPosts($json, $postType, $anio);
        }else{
            return false;
        }
    }
}

//https://des-fibabc.abc.es/abc/wp-content/themes/Newspaper-fibabc/helpers/UpdateBCViewsField.php?access=vocento&anio=2018&post_type=cortometrajes
//https://des-fibabc.abc.es/abc/wp-content/themes/Newspaper-fibabc/helpers/UpdateBCViewsField.php?access=vocento&anio=2018&post_type=i-cortos
//https://des-fibabc.abc.es/abc/wp-content/themes/Newspaper-fibabc-2020/helpers/UpdateBCViewsField.php?access=vocento&anio=2018&post_type=-60seg

/* LO DEJAREMOS COMENTADO HASTA QUE SE HABILITE SU USO EN WP-CRON (ESTO SOLO SIRVE PARA EJECUTARLO POR URL CON EL NAVEGADOR) */

//if( (isset($_GET)) && (isset($_GET['access'])) && ($_GET['access'] == 'vocento') ){

//    $postTypeToUpdate = $_GET['post_type'];
//    $anio = $_GET['anio'];
//    $allowedPostTypes = array("cortometrajes", "i-cortos", "-60seg", "invitados");
//
//    if (in_array($postTypeToUpdate, $allowedPostTypes)) {
//        $bcViewsObject = new UpdateBCViewsField($postTypeToUpdate, $anio);
//        $bcViewsObject->updateBCViewsField();
//    }else{
//        echo "POST TYPE NO PERMITIDO";
//    }

    //wp_cron_fibabc_update_views_from_brightcove();
//}else{
    //echo "ACCESO NO PERMITIDO";
//}


if( (isset($argv)) && (isset($argv[1]))  ){
    $accesParam = $argv[1];
    if($accesParam == 'vocento'){
        wp_cron_fibabc_update_views_from_brightcove();
    }
}else{
    if( (isset($_GET)) && (isset($_GET['access'])) && ($_GET['access'] == 'vocento') ){
        wp_cron_fibabc_update_views_from_brightcove();
    }
}