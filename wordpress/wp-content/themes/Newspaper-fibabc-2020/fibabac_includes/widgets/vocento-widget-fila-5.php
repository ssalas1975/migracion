<?php
/**
 * Widget_Vocento_Fila_Cinco - WP_Widget
 * User: Alejandro Fernández González
 * Date: 29/07/19
 * Time: 08:35
 */

class Widget_Vocento_Fila_Cinco extends WP_Widget {


    /**
     * Constructor del Widget
     */
    public function __construct()
    {
        //Establecemos la info general del widget
        parent::__construct(
            'widget_vocento_fila_5',
            __('Widget Vocento Fila Cinco', 'widget_vocento_fila_5_wp'),
            array('description' => __( 'Widget Vocento Fila Cinco', 'widget_vocento_fila_5_wp' ))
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
            $title = __( 'Título', 'widget_vocento_fila_5_wp' );
        }

        if ( isset( $instance[ 'type' ] ) ) {
            $typeSelected = $instance[ 'type' ];
        }
        else {
            $typeSelected = __( 'Tipo', 'widget_vocento_fila_5_wp' );
        }

        if ( isset( $instance[ 'post_type' ] ) ) {
            $postTypeSelected = $instance[ 'post_type' ];
        }
        else {
            $postTypeSelected = __( 'Tipo de Post', 'widget_vocento_fila_5_wp' );
        }

        $arrayTypes = array(
            'mas_recientes'      => 'Más recientes',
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
        return $instance;
    }


    /**
     * Frontend del Widget - Mostrar los datos en el frontal a partir de la configuración establecida en backend
     */
    public function widget($args, $instance, $print = true, $page = 1, $filterValue = false, $currentWidgetId = '')
    {
        /*echo '<!-- WIDGET_VOCENTO_FILA_5_PARAMS:';
        var_dump($args);
        echo ' -->';

        echo '<!-- WIDGET_VOCENTO_FILA_5_PARAMS:';
        var_dump($instance);
        var_dump($filterValue);
        echo ' -->';*/

        //Init de las propiedades necesarias para el widget (title, type, post_type, number_of_posts)
        $titleWidget = ( ! empty( $instance['title'] ) ) ? strip_tags( $instance['title'] ) : 'FIBABC';
        $typeSelected = ( ! empty( $instance['type'] ) ) ? strip_tags( $instance['type'] ) : 'mas_recientes';
        $postTypeSelected = ( ! empty( $instance['post_type'] ) ) ? strip_tags( $instance['post_type'] ) : 'all';
        $numberOfPostsWidget = 5;

        $markup = fibabc_get_analytic_markup();

        //En AJAX se envia el filterValue: Si no es AJAX usamos el $typeSelected elegido desde el backend
        if(!$filterValue){
            $filterValue = $typeSelected;
        }

        //Generamos un id aleatorio para el bloque HTML (en AJAX lo recibimos)
        if(empty($currentWidgetId)){
            $widgetId = rand();
        }else{
            $widgetId = $currentWidgetId;
        }

        //Init necesario de la variable $dataToShow
        $dataToShow = null;

        // Obtenemos el tipo de post elegido en backend
        if($postTypeSelected == 'all'){

            $dataToShow = array('cortometrajes', 'i-cortos', '-60seg');

        }elseif($postTypeSelected == 'cortos'){

            $dataToShow = array('cortometrajes');

        }elseif($postTypeSelected == 'i-cortos'){

            $dataToShow = array('i-cortos');

        }elseif($postTypeSelected == '-60seg'){

            $dataToShow = array('-60seg');
        }

        global $wpdb;

        //INICIO: Obtenemos el número total de elementos a mostrar (del postType elegido dsde el backend)
        $argsTotal = array('posts_per_page' => -1, 'post_type' => $dataToShow, 'post_status' => 'publish');
        $queryTotal = new WP_Query( $argsTotal );
        $totalPosts = $queryTotal->post_count;
        $numPages = ceil($totalPosts/$numberOfPostsWidget);
        $offSetArray = ($page-1) * $numberOfPostsWidget;
        //FIN: Obtenemos el número total de elementos a mostrar

        $styleOpacity = '';
        if($print){
            $widgetVocentoOutput = '<div id="fila-cinco-widget-object-'.$widgetId.'" data-post-type="'.$postTypeSelected.'" class="fila-cinco-widget td_block_wrap td_block_16 td_uid_27_'.$widgetId.'_rand td-pb-border-top td_block_template_1 td-column-3 td_block_padding" data-td-block-uid="td_uid_27_'.$widgetId.'">';

            $widgetVocentoOutput .= '
            <div class="td-block-title-wrap">
                <h4 class="block-title td-block-title">
                    <span class="td-pulldown-size">'.$titleWidget.'</span>
                </h4>
            </div>';

            $widgetVocentoOutput .= '<div id="td_uid_27_'.$widgetId.'" class="td_block_inner td-column-3">';

            $widgetVocentoOutput .= '<div class="td-block-row" id="row-widget-fila-cinco-'.$widgetId.'">';
        }else{
            $styleOpacity = 'style="opacity: 1;"';
        }

        if($filterValue == 'mas_vistos'){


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
                LIMIT $offSetArray, $numberOfPostsWidget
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

        }elseif($filterValue == 'mas_votados'){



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
                $apiHcData = array_slice($apiHcData, $offSetArray, $numberOfPostsWidget);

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

        }elseif($filterValue == 'mejor_valorados'){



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
                $apiHcData = array_slice($apiHcData, $offSetArray, $numberOfPostsWidget);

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

        }elseif ($filterValue == 'mas_recientes'){

            $hayPosts = false;

            $dataToShowStr = '';
            foreach($dataToShow as $data){
                $dataToShowStr .= "'" . $data . "'";
                $dataToShowStr .= "," ;
            }
            $dataToShowStr = substr($dataToShowStr, 0, -1);

            $vli = $markup['voc_tcnew'] . '.' . $markup['voc_se'];
            $dataMarkup = str_replace("'", '', $dataToShowStr);
            $analiticaMark = '#vca=mod-lo-mas-p[NUMBER]&vmcl=reciente&vso='.$dataMarkup.'&vli='.$vli.'&vtm_loMas=si';

            $query_string = "SELECT $wpdb->posts.*
                FROM $wpdb->posts, $wpdb->postmeta
                WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id 
                AND $wpdb->posts.post_type IN ($dataToShowStr)
                AND $wpdb->posts.post_status = 'publish'
                GROUP BY $wpdb->posts.ID
                ORDER BY $wpdb->posts.post_modified DESC
                LIMIT $offSetArray, $numberOfPostsWidget
             ";

//            echo '<!-- query_mas_recientes:';
//            var_dump($query_string);
//            echo ' -->';

            $results = $wpdb->get_results($query_string, ARRAY_A);
            //echo '<!-- resultados_mas_recientes:';

            $resultsToIterate = array();
            foreach($results as $resultPost){
                $post_modified = $resultPost['post_modified'];
                $merged = array_merge($resultPost, array('post_modified'=>$post_modified));
                $resultsToIterate[] = $merged;
            }

//            var_dump($resultsToIterate);
//            echo ' -->';

            if(count($resultsToIterate) > 0 ){
                $hayPosts = true;
            }
        }

        if ( $hayPosts ) {

            $widgetVocentoOutput .= '
            <input style="display: none;" id="fila-cinco-current-page-'.$widgetId.'" type="hidden" value="'.$page.'">
            <input style="display: none;" id="fila-cinco-numpages-page-'.$widgetId.'" type="hidden" value="'.$numPages.'">';

            $contPosts = 1;

            foreach ( $resultsToIterate as $postToShow ){

                //echo '<!-- POST_ID:' . $postToShow['ID'] . ' -->';

                $postId = $postToShow['ID'];
                $tituloPost = get_the_title( $postId);
                $directorPost = get_post_meta($postId, 'director', true);
                $generoPost = get_post_meta($postId, 'genero', true);

                $td_article_date_unix = get_the_time('U', $postId);

                //Obtenemos los datos a mostrar (la fuente de datos [BC o HC] se elige desde el backend)
                if($filterValue == 'mas_vistos'){

                    //BC - brightcove_views
                    $infoText = '<span class="visualizaciones voc-widget">';
                    $brightcoveViews = get_post_meta($postId, 'brightcove_views', true);
                    if( (!isset($brightcoveViews)) || (empty($brightcoveViews)) ){
                        $brightcoveViews = 0;
                    }

                    if( ($brightcoveViews == 0) || ($brightcoveViews > 1) ){
                        $strViews = ' visualizaciones';
                    }else{
                        $strViews = ' visualización';
                    }

                    $infoText .= '<strong>' . $brightcoveViews . '</strong>' . $strViews;
                    $infoText .= '</span>';

                }elseif($filterValue == 'mas_votados'){

                    //HC - rank_summatory - votos
                    $infoText = '<span class="visualizaciones voc-widget">';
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
                    $infoText .= '<strong>' . $rank . '</strong>' . $strViewsRank;
                    $infoText .= '</span>';

                }elseif($filterValue == 'mejor_valorados'){

                    //HC - media_votes - valoracion
                    $infoText = '<span class="visualizaciones voc-widget">';
                    $candidatoId = get_post_meta($postId, 'candidato_id', true);
                    if(isset($arrayInfoElementos[$candidatoId])){
                        $valoracion = $arrayInfoElementos[$candidatoId];
                        $numberStars = intval($valoracion);
                    }else{
                        $numberStars = 0;
                    }
                    $strStars = printStarsValorados($numberStars);
                    $infoText .= '<div class="td-review-final-star voc_widget-stars">';
                    $infoText .= $strStars;
                    $infoText .= '</div> ';
                    $infoText .= '</span>';
                }elseif($filterValue == 'mas_recientes'){

                    $infoText = '
                    <span class="td-post-date module-fila-cinco">
                        <time class="entry-date updated td-module-date" datetime="' . date(DATE_W3C, $td_article_date_unix) . '">
                        ' . get_the_time(get_option('date_format'), $postId) . '
                        </time>
                    </span>      
                    ';
                }

                //Obtenemos datos del post
                $linkPost = get_permalink($postId);
                $linkPost .= $analiticaMark;
                $linkPost = str_replace('[NUMBER]', $contPosts, $linkPost);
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

                if (has_post_thumbnail($postId)){
                    $strImage = '<img 
                         width="218"
                         height="150"
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$thumbnailPost.'"
                         srcset="'.$thumbnailPost.' 218w, '.$thumbnailPost_170.' 100w"
                         sizes="(max-width: 218px) 100vw, 218px"
                         alt="" title="'.$tituloPost.'">';
                }else{
                    $strImage = '<img 
                         width="218"
                         height="150"
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$defaultThumbnailPost.'"
                         alt="" title="'.$tituloPost.'">';
                }

                //Si el post es de tipo video se muestra el icono de play (se establece en el backend en la página del post)
                $strVideoIcon = '';
                if ( get_post_format($postId) == 'video' ) {

                    $strVideoIcon = '
                        <span data-format="'.get_post_format($postId).'" class="td-video-play-ico">
                            <img width="40"
                                 height="40"
                                 class="td-retina"
                                 src="'.get_site_url().'/wp-content/themes/Newspaper/images/icons/ico-video-large.png" 
                                 alt="video">
                        </span>';
                }

                $widgetVocentoOutput .= '
                <div class="td-block-span4">
                    <div class="td_module_mx7 td_module_wrap td-animation-stack">
                        <div class="td-module-image">
                            <div class="td-module-thumb">
                                <a href="'.$linkPost.'" rel="bookmark" class="td-image-wrap" title="'.$tituloPost.'">
                                    '.$strImage.' 
                                    '.$strVideoIcon.'    
                                </a> 
                            </div>                
                            <a class="td-post-category">'.$postTypeLabel.'</a>                           
                         </div>
                        <div class="item-details">
                            <h3 class="entry-title td-module-title">
                                <a href="'.$linkPost.'" rel="bookmark" title="'.$tituloPost.'">'.$tituloPost.'</a>
                            </h3>
                            <div class="td-module-meta-info">
                                <span class="td-post-author-name">
                                    <a href="#">'.$directorPost.'</a>
                                </span>     
                                 '.$infoText.'                         
                                <a class="entry-category genero">' .$generoPost. '</a>        
                            </div>        
                        </div>
                    </div><!-- ./td_module_mx7 -->
			    </div> <!-- ./td-block-span4 -->';

                $contPosts++;
            }

            if($print){
                $widgetVocentoOutput .= '
                    </div><!--./td-block-row-->
                </div><!-- ./td_block_inner .td-column-3-->';

                //primera página (para cuando el widget se pinta por prmera vez en el front)
                if($page == 1){
                    $classCssPrev = ' ajax-page-disabled';
                }

                //última página (para cuando el widget se pinta por prmera vez en el front)
                if($numPages == $page){
                    $classCssNext = ' ajax-page-disabled';
                }

                $widgetVocentoOutput .= '
                <div id="widget_fila_cinco_vocento_paginator_'.$widgetId.'" class="td-next-prev-wrap">
                    <a id="fila-cinco-paginate-prev-'.$widgetId.'" style="cursor: pointer;" class="fila-cinco-enlace-pagination vocento-td-ajax-prev-page'.$classCssPrev.'" data-td_filter_value="'.$filterValue.'" data-widget-id="'.$widgetId.'"  >
                        <i class="td-icon-font td-icon-menu-left"></i>
                    </a>
                    <a id="fila-cinco-paginate-next-'.$widgetId.'" style="cursor: pointer;" class="fila-cinco-enlace-pagination vocento-td-ajax-next-page'.$classCssNext.'" data-td_filter_value="'.$filterValue.'" data-widget-id="'.$widgetId.'"  >
                        <i class="td-icon-font td-icon-menu-right"></i>
                    </a>
                </div>';
                $widgetVocentoOutput .= '</div><!-- ./fila-cinco-widget .td_block_wrap -->';
            }
        }

        if($print){
            //mostramos los datos con su HTML
            echo $widgetVocentoOutput;
        }else{
            //devolvemos los datos con su HTML
            return $widgetVocentoOutput;
        }
    } //cierre de function widget
} //cierre de la clase
?>