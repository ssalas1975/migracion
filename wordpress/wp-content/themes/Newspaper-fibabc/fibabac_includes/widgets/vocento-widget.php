<?php
/**
 * Widget_Vocento - WP_Widget
 * User: Alejandro Fernández González
 * Date: 05/06/19
 * Time: 14:39
 */

class Widget_Vocento extends WP_Widget {


    /**
     * Constructor del Widget
     */
    public function __construct()
    {
        //Establecemos la info general del widget
        parent::__construct(
            'widget_vocento',
            __('Widget Vocento', 'widget_vocento_wp'),
            array('description' => __( 'Widget Vocento', 'widget_vocento_wp' ))
        );
    }


    /**
     * Backend del Widget -(generar form de configuración)
     */
    public function form( $instance ) {

        //Obtenemos la propiedades del widget para generar el <form> de cnfiguración del widget en el backend
        if ( isset( $instance[ 'title' ] ) ) {
            $title = $instance[ 'title' ];
        }
        else {
            $title = __( 'Título', 'widget_vocento_wp' );
        }

        if ( isset( $instance[ 'type' ] ) ) {
            $typeSelected = $instance[ 'type' ];
        }
        else {
            $typeSelected = __( 'Tipo', 'widget_vocento_wp' );
        }

        if ( isset( $instance[ 'post_type' ] ) ) {
            $postTypeSelected = $instance[ 'post_type' ];
        }
        else {
            $postTypeSelected = __( 'Tipo de Post', 'widget_vocento_wp' );
        }

        if ( isset( $instance[ 'number_of_posts' ] ) ) {
            $numberOfPosts = $instance[ 'number_of_posts' ];
        }
        else {
            $numberOfPosts = __( '10', 'widget_vocento_wp' );
        }

        if ( isset( $instance[ 'format' ] ) ) {
            $formatSelected = $instance[ 'format' ];
        }
        else {
            $formatSelected = __( 'Formato', 'widget_vocento_wp' );
        }

        $arrayTypes = array(
            'mas_vistos'         => 'Más vistos (BrightCove)',
            'mas_votados'        =>  'Más votados (Herramienta Concursos)',
            'mejor_valorados'    =>  'Mejor valorados (Herramienta Concursos)'
        );

        $arrayPostTypes = array(
            'all'           => 'Todos',
            'cortos'        => 'Cortos',
            'i-cortos'      => 'i-Cortos',
            '-60seg'        => '60 segundos'
        );

        $arrayFormats = array(
            '1'        => 'Formato 1 (Imagen medium)',
            '2'        => 'Formato 2 (Imagen small + Director y Genero)'
        );

        ?>
        <p>
            <label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Título:' ); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>"
                   name="<?php echo $this->get_field_name( 'title' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $title ); ?>"
            />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id( 'type' ); ?>"><?php _e( 'Tipo:' ); ?></label>
            <select class="widefat" id="<?php echo $this->get_field_id( 'type' ); ?>" name="<?php echo $this->get_field_name( 'type' ); ?>" >
                <?php
                foreach($arrayTypes as $key=>$value) {
                    $selectedString = '';
                    if($key == $typeSelected){
                        $selectedString = 'selected="selected"';
                    }
                    echo '<option value="' . $key . '" ' . $selectedString . '>' . $value . '</option>';
                } ?>
                <select/>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id( 'post_type' ); ?>"><?php _e( "Tipo de Post (Cortos, i-Cortos, 60 segundos, Todos)" ); ?></label>
            <select class="widefat" id="<?php echo $this->get_field_id( 'post_type' ); ?>" name="<?php echo $this->get_field_name( 'post_type' ); ?>" >
                <?php
                foreach($arrayPostTypes as $key=>$value) {
                    $selectedString = '';
                    if($key == $postTypeSelected){
                        $selectedString = 'selected="selected"';
                    }
                    echo '<option value="' . $key . '" ' . $selectedString . '>' . $value . '</option>';
                } ?>
                <select/>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id( 'number_of_posts' ); ?>"><?php _e( 'Cantidad (por defecto 10 - IMPORTANTE: para Formato 1 debe ser un número par ya que cada fila es de 2 elementos):' ); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'number_of_posts' ); ?>"
                   name="<?php echo $this->get_field_name( 'number_of_posts' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $numberOfPosts ); ?>"
            />
        </p>

        <p>
            <label for="<?php echo $this->get_field_id( 'format' ); ?>"><?php _e( 'Formato:' ); ?></label>
            <select class="widefat" id="<?php echo $this->get_field_id( 'format' ); ?>" name="<?php echo $this->get_field_name( 'format' ); ?>" >
                <?php
                foreach($arrayFormats as $key=>$value) {
                    $selectedString = '';
                    if($key == $formatSelected){
                        $selectedString = 'selected="selected"';
                    }
                    echo '<option value="' . $key . '" ' . $selectedString . '>' . $value . '</option>';
                } ?>
                <select/>
        </p>

        <?php
    } //cierre de function form


    /**
     * Backend del Widget - Guardar la configuración del widget
     */
    public function update( $new_instance, $old_instance ) {
        //Actualizamos los datos del widget (desde el backend)
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['type'] = $new_instance['type'];
        $instance['post_type'] = $new_instance['post_type'];
        $instance['number_of_posts'] = ( ! empty( $new_instance['number_of_posts'] ) ) ? strip_tags( $new_instance['number_of_posts'] ) : '10';
        $instance['format'] = $new_instance['format'];
        return $instance;
    }


    /**
     * Frontend del Widget - Mostrar los datos en el frontal a partir de la configuración establecida en backend
     */
    public function widget($args, $instance)
    {
        /*echo '<!-- WIDGET_VOCENTO_PARAMS:';
        var_dump($args);
        echo ' -->';

        echo '<!-- WIDGET_VOCENTO_PARAMS:';
        var_dump($instance);
        echo ' -->';*/

        //Init de las propiedades necesarias para el widget (title, type, post_type, number_of_posts)
        $titleWidget = ( ! empty( $instance['title'] ) ) ? strip_tags( $instance['title'] ) : 'FIBABC';
        $typeSelected = ( ! empty( $instance['type'] ) ) ? strip_tags( $instance['type'] ) : 'mas_vistos';
        $postTypeSelected = ( ! empty( $instance['post_type'] ) ) ? strip_tags( $instance['post_type'] ) : 'all';
        $numberOfPostsWidget = ( ! empty( $instance['number_of_posts'] ) ) ? strip_tags( $instance['number_of_posts'] ) : '10';
        $formatSelected = ( ! empty( $instance['format'] ) ) ? strip_tags( $instance['format'] ) : '1';

        //Generamos un id aleatorio para el bloque HTML
        $widgetId = rand();

        //Init necesario de la variable $dataToShow
        $dataToShow = null;
        $widgetVocentoOutput = '';

        $markup = fibabc_get_analytic_markup();

        if($formatSelected == '1') {

            $widgetVocentoOutput .= '<div class="td_block_wrap td_block_15 td_block_widget td_uid_20_' .$widgetId. '_rand td_with_ajax_pagination td-pb-border-top mas_vistos_fibabc_widget td_block_template_1 td-column-1 td_block_padding"
            data-td-block-uid="td_uid_20_' .$widgetId. '">';

        }elseif($formatSelected == '2') {

            $widgetVocentoOutput .= '<div class="td_block_wrap td_block_7 td_block_widget td_uid_21_' .$widgetId. '_rand td-pb-border-top mas_vistos_fibabc td_block_template_1 td-column-1 td_block_padding" 
            data-td-block-uid="td_uid_21_' .$widgetId. '">';

        }

        $widgetVocentoOutput .= '<div class="td-block-title-wrap"><h4 class="block-title td-block-title"><span class="td-pulldown-size">'.$titleWidget.'</span></h4></div>';

        if($formatSelected == '1') {
            $widgetVocentoOutput .= '<div id="td_uid_20_'.$widgetId.'" class="td_block_inner td-column-1">';
        }elseif($formatSelected == '2') {
            $widgetVocentoOutput .= '<div id="td_uid_21_'.$widgetId.'" class="td_block_inner">';
        }

        // Obtenemos el tipo de post elegido en backend
        if($postTypeSelected == 'all'){

            $dataToShow = array('cortometrajes', 'i-cortos', '-60seg');
            //Filtro del post type enviado para el botón de "Ver más"
            $strButtonType = 'todos';

        }elseif($postTypeSelected == 'cortos'){

            $dataToShow = array('cortometrajes');
            //Filtro del post type enviado para el botón de "Ver más"
            $strButtonType = 'cortometrajes';

        }elseif($postTypeSelected == 'i-cortos'){

            $dataToShow = array('i-cortos');
            //Filtro del post type enviado para el botón de "Ver más"
            $strButtonType = 'icortos';

        }elseif($postTypeSelected == '-60seg'){

            $dataToShow = array('-60seg');
            //Filtro del post type enviado para el botón de "Ver más"
            $strButtonType = '60seg';
        }

        global $wpdb;

        if($typeSelected == 'mas_vistos'){

            $hayPosts = false;

            $dataToShowStr = '';
            foreach($dataToShow as $data){
                $dataToShowStr .= "'" . $data . "'";
                $dataToShowStr .= "," ;
            }
            $dataToShowStr = substr($dataToShowStr, 0, -1);

            $vli = $markup['voc_tcnew'] . '.' . $markup['voc_se'];
            $dataMarkup = str_replace("'", '', $dataToShowStr);
            $analiticaMark = '#vca=mod-lo-mas-p[NUMBER]&vmcl=visto&vso='.$dataMarkup.'&vli='.$vli.'&vtm_loMas=si';

            $query_string = "SELECT $wpdb->posts.*
                FROM $wpdb->posts, $wpdb->postmeta
                WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id 
                AND $wpdb->posts.post_type IN ($dataToShowStr)
                AND $wpdb->posts.post_status = 'publish'
                AND $wpdb->postmeta.meta_key = 'brightcove_views'
                AND $wpdb->postmeta.meta_value != ''
                ORDER BY CAST($wpdb->postmeta.meta_value as unsigned) DESC
                LIMIT $numberOfPostsWidget
             ";

//            echo '<!-- query_mas_vistos:';
//            var_dump($query_string);
//            echo ' -->';

            $results = $wpdb->get_results($query_string, ARRAY_A);
            //echo '<!-- resultados_mas_vistos:';

            $resultsToIterate = array();
            foreach($results as $resultPost){
                $brightcove_views = get_post_meta($resultPost['ID'], 'brightcove_views', true);
                $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views));
                $resultsToIterate[] = $merged;
            }

            array_sort_by_column($resultsToIterate, 'brightcove_views');
            //var_dump($resultsToIterate);
            //echo ' -->';

            if(count($resultsToIterate) > 0 ){
                $hayPosts = true;
            }


        }elseif($typeSelected == 'mas_votados'){

            if($postTypeSelected == 'all'){

                $jsonHcResponse = getAllMasVotados();
                $dataToShowStr = '';
                foreach($dataToShow as $data){
                    $dataToShowStr .= "'" . $data . "'";
                    $dataToShowStr .= "," ;
                }
                $dataToShowStr = substr($dataToShowStr, 0, -1);

            }else{
                $jsonHcResponse = getMasVotados($dataToShow[0]);
                $dataToShowStr = "'". $dataToShow[0] . "'";
            }

            $vli = $markup['voc_tcnew'] . '.' . $markup['voc_se'];
            $dataMarkup = str_replace("'", '', $dataToShowStr);
            $analiticaMark = '#vca=mod-lo-mas-p[NUMBER]&vmcl=votado&vso='.$dataMarkup.'&vli='.$vli.'&vtm_loMas=si';

            if($jsonHcResponse){
                $arrayElementos = array();
                $arrayInfoElementos = array();

                $apiHcData = $jsonHcResponse[0]['options'];
                $apiHcData = array_slice($apiHcData, 0, $numberOfPostsWidget);

                foreach($apiHcData as $video){
                    array_push($arrayElementos, $video['id']);
                    $arrayInfoElementos[$video['id']] = $video['rank_summatory'];
                }

                $hayPosts = false;

                //Generamos la consulta a partir de los datos seleccionados en el backend
                $strElementos = implode(",", $arrayElementos);


                $query_string = "SELECT $wpdb->posts.* , $wpdb->postmeta.*
                    FROM $wpdb->posts, $wpdb->postmeta
                    WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
                    AND $wpdb->posts.post_status = 'publish'
                    AND $wpdb->posts.post_type IN ($dataToShowStr)
                    AND $wpdb->postmeta.meta_key = 'candidato_id'
                    AND $wpdb->postmeta.meta_value IN ($strElementos)
                    LIMIT $numberOfPostsWidget
                 ";

//                echo '<!-- vocento_widget_query_mas_votados:';
//                var_dump($query_string);
//                echo ' -->';

                $results = $wpdb->get_results($query_string, ARRAY_A);
                //echo '<!-- vocento_widget_resultados_mas_votados:';

                $resultsToIterate = array();
                foreach($results as $resultPost){
                    $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                    $merged = array_merge($resultPost, array('rank_summatory'=>$arrayInfoElementos[$candidatoId]));
                    $resultsToIterate[] = $merged;
                }

                array_sort_by_column($resultsToIterate, 'rank_summatory');
                //var_dump($resultsToIterate);
                //echo ' -->';

                if(count($resultsToIterate) > 0 ){
                    $hayPosts = true;
                }
            }

        }elseif($typeSelected == 'mejor_valorados'){



            if($postTypeSelected == 'all'){

                $jsonHcResponse = getAllMasValorados();
                $dataToShowStr = '';
                foreach($dataToShow as $data){
                    $dataToShowStr .= "'" . $data . "'";
                    $dataToShowStr .= "," ;
                }
                $dataToShowStr = substr($dataToShowStr, 0, -1);

            }else{
                $jsonHcResponse = getMasValorados($dataToShow[0]);
                $dataToShowStr = "'". $dataToShow[0] . "'";
            }

            $vli = $markup['voc_tcnew'] . '.' . $markup['voc_se'];
            $dataMarkup = str_replace("'", '', $dataToShowStr);
            $analiticaMark = '#vca=mod-lo-mas-p[NUMBER]&vmcl=valorado&vso='.$dataMarkup.'&vli='.$vli.'&vtm_loMas=si';

            if($jsonHcResponse){
                $arrayElementos = array();
                $arrayInfoElementos = array();

                $apiHcData = $jsonHcResponse[0]['options'];
                $apiHcData = array_slice($apiHcData, 0, $numberOfPostsWidget);

                foreach($apiHcData as $video){
                    array_push($arrayElementos, $video['id']);
                    $arrayInfoElementos[$video['id']] = $video['media_votes'];
                }

                $hayPosts = false;

                $strElementos = implode(",", $arrayElementos);

                $query_string = "SELECT $wpdb->posts.* , $wpdb->postmeta.*
                    FROM $wpdb->posts, $wpdb->postmeta
                    WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
                    AND $wpdb->posts.post_status = 'publish'
                    AND $wpdb->posts.post_type IN ($dataToShowStr)
                    AND $wpdb->postmeta.meta_key = 'candidato_id'
                    AND $wpdb->postmeta.meta_value IN ($strElementos)
                    LIMIT $numberOfPostsWidget
                ";

//                echo '<!-- query_mas_valorados:';
//                var_dump($query_string);
//                echo ' -->';

                $results = $wpdb->get_results($query_string, ARRAY_A);
                //echo '<!-- resultados_mas_valorados:';

                $resultsToIterate = array();
                foreach($results as $resultPost){
                    $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                    $merged = array_merge($resultPost, array('media_votes'=>$arrayInfoElementos[$candidatoId]));
                    $resultsToIterate[] = $merged;
                }

                array_sort_by_column($resultsToIterate, 'media_votes');
                //var_dump($resultsToIterate);
                //echo ' -->';

                if(count($resultsToIterate) > 0 ){
                    $hayPosts = true;
                }
            }
        }

        if ( $hayPosts ) {

            $index = 1;

            foreach ( $resultsToIterate as $postToShow ){

                //echo '<!-- POST_ID:' . $postToShow['ID'] . ' -->';

                $postId = $postToShow['ID'];
                $tituloPost = get_the_title( $postId);
                $directorPost = get_post_meta($postId, 'director', true);
                $generoPost = get_post_meta($postId, 'genero', true);

                //Obtenemos los datos a mostrar (la fuente de datos [BC o HC] se elige desde el backend)
                if($typeSelected == 'mas_vistos'){

                    //BC - brightcove_views
                    $brightcoveViews = get_post_meta($postId, 'brightcove_views', true);
                    if( (!isset($brightcoveViews)) || (empty($brightcoveViews)) ){
                        $brightcoveViews = 0;
                    }

                    if( ($brightcoveViews == 0) || ($brightcoveViews > 1) ){
                        $strViews = ' visualizaciones';
                    }else{
                        $strViews = ' visualización';
                    }

                    $infoText = '<strong>' . $brightcoveViews . '</strong>' . $strViews;

                }elseif($typeSelected == 'mas_votados'){

                    //HC - rank_summatory - votos
                    $candidatoId = get_post_meta($postId, 'candidato_id', true);
                    if(isset($arrayInfoElementos[$candidatoId])){
                        $rank = $arrayInfoElementos[$candidatoId];
                        $rank = intval($rank);

                        if( ($rank == 0) || ($rank > 1) ){
                            $strViewsRank = ' votos';
                        }else{
                            $strViewsRank = ' voto';
                        }
                    }else{
                        $rank = 0;
                        $strViewsRank = ' votos';
                    }
                    $infoText = '<strong>' . $rank . '</strong>' . $strViewsRank;

                }elseif($typeSelected == 'mejor_valorados'){

                    //HC - media_votes - valoracion
                    $candidatoId = get_post_meta($postId, 'candidato_id', true);
                    if(isset($arrayInfoElementos[$candidatoId])){
                        $valoracion = $arrayInfoElementos[$candidatoId];
                        $numberStars = intval($valoracion);
                    }else{
                        $numberStars = 0;
                    }
                    $strStars = printStarsValorados($numberStars);
                    $infoText = '<div class="td-review-final-star voc_widget-stars">';
                    $infoText .= $strStars;
                    $infoText .= '</div> ';
                }

                //Obtenemos datos del post
                $linkPost = get_permalink($postId);
                $linkPost .= $analiticaMark;
                $linkPost = str_replace('[NUMBER]', $index, $linkPost);
                $postType = get_post_type($postId);

                //Configuramos el label del post
                switch($postType)
                {
                    case 'cortometrajes':
                        $postTypeLabel = 'cortos';
                        break;
                    case '-60seg':
                        $postTypeLabel = '60seg.';
                        break;
                    case 'i-cortos':
                        $postTypeLabel = 'i-cortos';
                        break;
                    default:
                        //por default ponemos literal cortos (no debería de darse este caso...pero lo controlamos por si acaso)
                        $postTypeLabel = 'cortos';
                }

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $post_thumb_id = NULL;
                if (has_post_thumbnail($postId)) {
                    $tmp_get_post_thumbnail_id = get_post_thumbnail_id($postId);
                    if (!empty($tmp_get_post_thumbnail_id)) {
                        $post_thumb_id = $tmp_get_post_thumbnail_id;
                    }
                }

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $td_temp_image_url = wp_get_attachment_image_src($post_thumb_id, 'td_218x150');
                if( (isset($td_temp_image_url[0])) && (!empty($td_temp_image_url[0])) ){
                    $thumbnailPost = $td_temp_image_url[0];
                }else{
                    $thumbnailPost = get_the_post_thumbnail_url($postId, 'thumbnail');
                }

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $td_temp_image_url_170 = wp_get_attachment_image_src($post_thumb_id, 'td_100x70');
                if( (isset($td_temp_image_url_170[0])) && (!empty($td_temp_image_url_170[0])) ){
                    $thumbnailPost_170 = $td_temp_image_url_170[0];
                }else{
                    $thumbnailPost_170 = get_the_post_thumbnail_url($postId, 'thumbnail');
                }

                //Igual que el theme establecemos imágenes de "por defecto" (placeholder) para cuando un post no tiene "featured image"
                $defaultThumbnailPost = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_218x150.png';
                $defaultThumbnailPost_170 = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_100x70.png';

                //Abrimos la fila HTML - td-cust-row
                if( ($index%2 != 0) && ($formatSelected == '1') ){
                    $widgetVocentoOutput .= '<div class="td-cust-row">';
                }

                $widgetVocentoOutput .= '<div class="td-block-span12">';

                if($formatSelected == '1') {

                    $widgetVocentoOutput .= '<div class="td_module_mx4 td_module_wrap td-animation-stack">
                    <div class="td-module-image">
                        <div class="td-module-thumb">
                            <a href="'.$linkPost.'"
                               rel="bookmark"
                               class="td-image-wrap"
                               title="'.$tituloPost.'">';

                    if (has_post_thumbnail($postId)){
                        $widgetVocentoOutput .= '<img 
                         width="218"
                         height="150"
                         class="entry-thumb"
                         src="'.$thumbnailPost.'"
                         srcset="'.$thumbnailPost.' 218w, '.$thumbnailPost_170.' 100w"
                         sizes="(max-width: 218px) 100vw, 218px"
                         alt="" title="'.$tituloPost.'">';
                    }else{
                        $widgetVocentoOutput .= '<img 
                         width="218"
                         height="150"
                         class="entry-thumb"
                         src="'.$defaultThumbnailPost.'"
                         alt="" title="'.$tituloPost.'">';
                    }

                    //Si el post es de tipo video se muestra el icono de play (se establece en el backend en la página del post)
                    if ( get_post_format($postId) == 'video' ) {

                        $widgetVocentoOutput .= '<span data-format="'.get_post_format($postId).'" class="td-video-play-ico">
                            <img width="40"
                                 height="40"
                                 class="td-retina"
                                 src="'.get_site_url().'/wp-content/themes/Newspaper/images/icons/ico-video-large.png" 
                                 alt="video">
                        </span>';
                    }

                    $widgetVocentoOutput .= '</a>
                            </div>
                            <a class="td-post-category">' .$postTypeLabel. '</a>
                        </div>
                        <h3 class="entry-title td-module-title">
                            <a href="' .$linkPost.  '" rel="bookmark" title="' .$tituloPost.  '">' .$tituloPost.  '</a>
                        </h3>
                        <span class="td-post-author-name vocento-widget">
                            <a href="#">'.$directorPost.'</a>
                        </span>
                        <span class="visualizaciones voc-widget">
                            ' .$infoText.  '
                        </span>
                    </div>';

                }elseif($formatSelected == '2'){

                    $widgetVocentoOutput .= '<div class="td_module_6 td_module_wrap td-animation-stack">
                        <div class="td-module-image">
                            <div class="td-module-thumb">
                                <a class="td-post-category">'.$postTypeLabel.'</a>
                                <a href="' .$linkPost.  '" rel="bookmark" class="td-image-wrap" title="'.$tituloPost. '">';

                    if (has_post_thumbnail($postId)){
                        $widgetVocentoOutput .= '<img 
                         width="100" 
                         height="70"
                         class="entry-thumb"
                         src="' .$thumbnailPost.  '"
                         srcset="' .$thumbnailPost_170. ' 100w, '.$thumbnailPost.' 218w"
                         sizes="(max-width: 100px) 100vw, 100px" alt="" title="'.$tituloPost.'">';
                    }else{
                        $widgetVocentoOutput .= '<img 
                         data-thumb-id="420"
                         width="100" height="70"
                         class="entry-thumb"
                         src="' .$defaultThumbnailPost_170. '"                  
                         alt="" title="'.$tituloPost.'">';
                    }

                    //Si el post es de tipo video se muestra el icono de play (se establece en el backend en la página del post)
                    if ( get_post_format($postId) == 'video' ) {

                        $widgetVocentoOutput .= '<span class="td-video-play-ico td-video-small">
                            <img width="20"
                                 height="20"
                                 class="td-retina td-animation-stack-type0-2"
                                 src="'.get_site_url().'/wp-content/themes/Newspaper/images/icons/video-small.png"
                                 alt="video">
                        </span>';
                    }


                    $widgetVocentoOutput .= '</a>
                            </div>
                        </div>
                        <div class="item-details">
                            <h3 class="entry-title td-module-title">
                                <a href="'.$linkPost.'" rel="bookmark" title="'.$tituloPost.'">'.$tituloPost.'</a>
                            </h3>
                            <div class="td-module-meta-info">
                                <span class="td-post-author-name">
                                    <a href="#">'.$directorPost.'</a>
                                </span>
                                <span class="td-post-author module6-mas-vistos">
                                    '.$infoText.'
                                </span>
                                <a class="entry-category genero">'.$generoPost.'</a>
                            </div>
                        </div>
                    </div>';
                }

                $widgetVocentoOutput .= '</div> <!-- ./td-block-span12 -->';

                //Cerramos la fila HTML - td-cust-row
                if( ($formatSelected == '1') && ($index%2 == 0) ){
                    $widgetVocentoOutput .= '</div><!-- ./td-cust-row -->';
                }
                $index++;
            }
        }

        /*
         * Fix para cuando se crea este widget con un valor de numero de post impar (aunque está avisado que debe ser par en el backend en el form de creacion del widget)
         * o  si esta bien ocnfigurado el num de post pero en ese post type solo hay un numero de posts impar
         * Lo que se hace es forzar el cierre del div td-cust-row (ya que se abre en los impares y se cierra en los pares
         * y si el numero de posts resultante de la query es impar se sale del bucle sin haber cerrado ese div).
         */
        $numPostTotal = count($resultsToIterate);
        if( ($formatSelected == '1') && ($numPostTotal%2 != 0) ){
            $widgetVocentoOutput .= '</div><!-- ./td-cust-row-fix-results-impares-->';
        }

        $widgetVocentoOutput .= '<div class="page-nav pagenav-vocento-widget">
                    <a href="/novena-edicion/listados/?tipo=' . $strButtonType .   '&orden='.$typeSelected.'"
                       style="display: block;margin-left:25%;"
                       class="page">Ver todos</a>
                </div>
            </div><!-- ./td_block_inner ./td-column-1 -->
        </div><!-- ./td_block_wrap -->';

        echo $widgetVocentoOutput;
    } //cierre de function widget
} //cierre de la clase
?>