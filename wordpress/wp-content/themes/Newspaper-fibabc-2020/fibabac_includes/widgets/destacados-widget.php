<?php
/**
 * Destacados_Widget_Vocento - WP_Widget
 * User: Alejandro Fernández González
 * Date: 11/07/19
 * Time: 13:26
 */

class Destacados_Widget_Vocento extends WP_Widget {


    /**
     * Constructor del Widget
     */
    public function __construct()
    {
        //Establecemos la info general del widget
        parent::__construct(
            'destacados_widget_vocento',
            __('Destacados Widget Vocento', 'destacados_widget_vocento_wp'),
            array('description' => __( 'Destacados Widget Vocento', 'destacados_widget_vocento_wp' ))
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
            $title = __( 'Título', 'destacados_widget_vocento_wp' );
        }

        if ( isset( $instance[ 'post_type' ] ) ) {
            $postTypeSelected = $instance[ 'post_type' ];
        }
        else {
            $postTypeSelected = __( 'Tipo de Post', 'destacados_widget_vocento_wp' );
        }

        $arrayPostTypes = array(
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
            <label for="<?php echo $this->get_field_id( 'post_type' ); ?>"><?php _e( 'Tipo de Post:' ); ?></label>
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
        $instance['post_type'] = $new_instance['post_type'];
        return $instance;
    }


    /**
     * Frontend del Widget - Mostrar los datos en el frontal a partir de la configuración establecida en backend
     */
    public function widget($args, $instance, $print = true, $page = 1, $filterValue = 'mas_vistos', $currentWidgetId = '')
    {
        /*echo '<!-- WIDGET_DESTACADOS_VOCENTO_PARAMS:';
        var_dump($args);
        echo ' -->';

        echo '<!-- WIDGET_DESTACADOS_VOCENTO_PARAMS:';
        var_dump($instance);
        echo ' -->';

        echo '<!-- WIDGET_DESTACADOS_VOCENTO_PARAMS:';
        var_dump($print);
        echo ' -->';*/

        //Init de las propiedades necesarias para el widget (title, post_type)
        $titleWidget = ( ! empty( $instance['title'] ) ) ? strip_tags( $instance['title'] ) : 'FIBABC';
        $titleWidget = strtoupper($titleWidget);
        $postTypeSelected = ( ! empty( $instance['post_type'] ) ) ? strip_tags( $instance['post_type'] ) : 'cortos';

        // Obtenemos el tipo de post elegido en backend
        $dataToShow  = null;
        if($postTypeSelected == 'cortos'){
            $dataToShow = array('cortometrajes');
            $strPostType = 'cortometrajes';
        }elseif($postTypeSelected == 'i-cortos'){
            $dataToShow = array('i-cortos');
            $strPostType = 'icortos';
        }elseif($postTypeSelected == '-60seg'){
            $dataToShow = array('-60seg');
            $strPostType = '60seg';
        }

        $numberOfPostsWidget = 5;

        //INICIO: Obtenemos el numero total de elementos a mostrar
        $argsTotal = array('posts_per_page' => -1, 'post_type' => $dataToShow, 'post_status' => 'publish');
        $queryTotal = new WP_Query( $argsTotal );
        $totalPosts = $queryTotal->post_count;
        $numPages = ceil($totalPosts/$numberOfPostsWidget);
        $offSetArray = ($page-1) * $numberOfPostsWidget;
        //FIN: Obtenemos el numero total de elementos a mostrar

        global $wpdb;

        switch($filterValue)
        {
            case 'mas_vistos':

                $hayPosts = false;

                //Generamos la consulta a partir de los datos seleccionados en el backend
                $strPostTypeName = "'" . $dataToShow[0] . "'";
                $query_string = "SELECT $wpdb->posts.*
                    FROM $wpdb->posts, $wpdb->postmeta
                    WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id 
                    AND $wpdb->posts.post_type IN ($strPostTypeName)
                    AND $wpdb->posts.post_status = 'publish'
                    AND $wpdb->postmeta.meta_key = 'brightcove_views'
                    AND $wpdb->postmeta.meta_value != ''
                    ORDER BY CAST($wpdb->postmeta.meta_value as unsigned) DESC
                    LIMIT $offSetArray, $numberOfPostsWidget
                 ";

                $results = $wpdb->get_results($query_string, ARRAY_A);
                $resultsToIterate = array();
                foreach($results as $resultPost){
                    $brightcove_views = get_post_meta($resultPost['ID'], 'brightcove_views', true);
                    $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views));
                    $resultsToIterate[] = $merged;
                }

                array_sort_by_column($resultsToIterate, 'brightcove_views');
                if(count($resultsToIterate) > 0 ){
                    $hayPosts = true;
                }
                break;

            case 'mas_votados':

                $jsonHcResponse = getMasVotados($dataToShow[0]);
                if($jsonHcResponse){
                    $arrayElementos = array();
                    $arrayInfoElementos = array();

                    $apiHcData = $jsonHcResponse[0]['options'];

//                    echo '<!--DEBUG-DATA:';
//                    echo 'pagina es:' . $page;
//                    echo 'numberOfPostsWidget es:' . $numberOfPostsWidget;
//                    echo 'offset es:' . $offSetArray;
//                    echo ' -->';

                    $apiHcData = array_slice($apiHcData, $offSetArray, $numberOfPostsWidget);

//                    echo '<!--apiHcData:';
//                    var_dump($apiHcData);
//                    echo ' -->';

                    foreach($apiHcData as $video){
                        array_push($arrayElementos, $video['id']);
                        $arrayInfoElementos[$video['id']] = $video['rank_summatory'];
                    }

//                    echo '<!--args:';
//                    var_dump($args);
//                    echo ' -->';

                    $hayPosts = false;

                    $strElementos = implode(",", $arrayElementos);
                    $dataToShowStr = "'". $dataToShow[0] . "'";

                    $query_string = "SELECT $wpdb->posts.* , $wpdb->postmeta.*
                        FROM $wpdb->posts, $wpdb->postmeta
                        WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
                        AND $wpdb->posts.post_status = 'publish'
                        AND $wpdb->posts.post_type = $dataToShowStr
                        AND $wpdb->postmeta.meta_key = 'candidato_id'
                        AND $wpdb->postmeta.meta_value IN ($strElementos)
                    ";

//                    echo '<!-- query_mas_votados:';
//                    var_dump($query_string);
//                    echo ' -->';

                    $results = $wpdb->get_results($query_string, ARRAY_A);

                    $resultsToIterate = array();
                    foreach($results as $resultPost){
                        $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                        $merged = array_merge($resultPost, array('rank_summatory'=>$arrayInfoElementos[$candidatoId]));
                        $resultsToIterate[] = $merged;
                    }

                    array_sort_by_column($resultsToIterate, 'rank_summatory');

//                    echo '<!-- resultados_mas_votados:';
//                    var_dump($resultsToIterate);
//                    echo ' -->';

                    if(count($resultsToIterate) > 0 ){
                        $hayPosts = true;
                    }
                }
                break;

            case 'mas_valorados':

                $jsonHcResponse = getMasValorados($dataToShow[0]);

                if($jsonHcResponse){
                    $arrayElementos = array();
                    $arrayInfoElementos = array();

                    $apiHcData = $jsonHcResponse[0]['options'];
                    $apiHcData = array_slice($apiHcData, $offSetArray, $numberOfPostsWidget);

//                    echo '<!--DEBUG-DATA:';
//                    echo 'pagina es:' . $page;
//                    echo 'numberOfPostsWidget es:' . $numberOfPostsWidget;
//                    echo 'offset es:' . $offSetArray;
//                    echo ' -->';

                    foreach($apiHcData as $video){
                        array_push($arrayElementos, $video['id']);
                        $arrayInfoElementos[$video['id']] = $video['media_votes'];
                    }

//                    echo '<!--args:';
//                    var_dump($args);
//                    echo ' -->';

                    $hayPosts = false;

                    $strElementos = implode(",", $arrayElementos);
                    $dataToShowStr = "'". $dataToShow[0] . "'";

                    $query_string = "SELECT $wpdb->posts.* , $wpdb->postmeta.*
                        FROM $wpdb->posts, $wpdb->postmeta
                        WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
                        AND $wpdb->posts.post_status = 'publish'
                        AND $wpdb->posts.post_type = $dataToShowStr
                        AND $wpdb->postmeta.meta_key = 'candidato_id'
                        AND $wpdb->postmeta.meta_value IN ($strElementos)
                    ";

//                    echo '<!-- query_mas_valorados:';
//                    var_dump($query_string);
//                    echo ' -->';

                    $results = $wpdb->get_results($query_string, ARRAY_A);

                    $resultsToIterate = array();
                    foreach($results as $resultPost){
                        $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                        $merged = array_merge($resultPost, array('media_votes'=>$arrayInfoElementos[$candidatoId]));
                        $resultsToIterate[] = $merged;
                    }

                    array_sort_by_column($resultsToIterate, 'media_votes');

//                    echo '<!-- resultados_mas_valorados:';
//                    var_dump($resultsToIterate);
//                    echo '-->';

                    if(count($resultsToIterate) > 0 ){
                        $hayPosts = true;
                    }
                }
                break;
        }

        //Generamos un id aleatorio para el bloque HTML
        if(empty($currentWidgetId)){
            $widgetId = rand();
        }else{
            $widgetId = $currentWidgetId;
        }

        if($print){

            $arrayFilterOptions = array(
                'mas_vistos' => 'Más vistos',
                'mas_votados' => 'Más votados',
                'mas_valorados' => 'Mejor valorados',
                '30_mas_vistos' => 'Ranking 30 más Vistos'
            );

            $strFilterList = '';
            foreach($arrayFilterOptions as $slugFilter=>$filterLabel){

                if($slugFilter == 'mas_vistos'){
                    $cssFilterSelected = ' filtroseleccionado';
                }else{
                    $cssFilterSelected = '';
                }

                $strFilterList .= '
                <li class="td-subcat-item-destacados" style="transition: opacity 0.2s ease 0s; opacity: 1;">
                    <a class="enlace-mod-destacados filter-destacados-'.$widgetId.' td-subcat-link'.$cssFilterSelected.'" data-td_filter_value="'.$slugFilter.'" data-widget-id="'.$widgetId.'" style="cursor: pointer;" >'.$filterLabel.'</a>     
                </li>';
            }

            $styleOpacity = '';
            $widgetVocentoOutput = '<div data-name-for-listados="'.$strPostType.'" data-post-type="'.$postTypeSelected.'" class="widget_destacados_vocento_'.$widgetId.' td_block_wrap td_block_1 td-pb-border-top td_block_template_1 td-column-2">';
            $widgetVocentoOutput .= '    
                <div class="td-block-title-wrap">
                    <h4 class="block-title td-block-title">
                        <a class="td-pulldown-size widget_destacados_vocento_title_'.$widgetId.'">' .$titleWidget. '</a>
                    </h4>
                    <!-- para diseño mobile -->
                    
                    <div class="submenu-movil">
                        <ul>
                            <li class="td-subcat-item-destacados destacado-menu-movil" style="transition: opacity 0.2s ease 0s; opacity: 1;">
                                <a class="enlace-mod-destacados" style="cursor: pointer;">Más</a> 
                            </li>
                            '.$strFilterList.'    
                        </ul>
                    </div>
                    
                    <!-- para diseño mobile -->
                    
                    <div class="destacados-container-filters">
                        <ul>
                            '.$strFilterList.'    
                        </ul>
                    </div>	
                </div>';
        }else{
            $widgetVocentoOutput = '';
            $styleOpacity = 'style="opacity: 1;"';
        }

        //Ejecutamos la consulta
        if ( $hayPosts ) {
            //if ( $query->have_posts() ) {

            $widgetVocentoOutput .= '
            <input style="display: none;" id="current-page-'.$widgetId.'" type="hidden" value="'.$page.'">
            <input style="display: none;" id="numpages-page-'.$widgetId.'" type="hidden" value="'.$numPages.'">
            
            <div class="td_block_inner widget_destacados_vocento_block_inner_'.$widgetId.'">';
            $widgetVocentoOutput .= '<div class="td-block-row">';

            $index = 0;
            foreach ( $resultsToIterate as $postToShow ){
                //while ($query->have_posts()) {
                //$query->the_post();

                //echo '<!-- POST_ID:' . $postToShow['ID'] . ' -->';
                $postId = $postToShow['ID'];

                $tituloPost = get_the_title($postId);
                //$postId = get_the_ID();
                $directorPost = get_post_meta($postId, 'director', true);
                $linkPost = get_permalink($postId);
                $postType = get_post_type($postId);

                $videoInfo = '';
                if ( get_post_format($postId) == 'video' ) {

                    if($index == 0){
                        $videoInfo = '
                        <span class="td-video-play-ico">
                            <img 
                             width="40"
                             height="40"
                             class="td-retina td-animation-stack-type0-2" 
                             src="/wp-content/themes/Newspaper/images/icons/ico-video-large.png"
                             alt="video">
                        </span>';
                    }else{
                        $videoInfo = '
                        <span class="td-video-play-ico td-video-small">
                            <img 
                                width="20" 
                                height="20" 
                                class="td-retina td-animation-stack-type0-2" 
                                src="/wp-content/themes/Newspaper/images/icons/video-small.png" 
                                alt="video">
                        </span>';
                    }
                }

                //Configuramos el label del post
                switch($postType)
                {
                    case 'cortometrajes':
                        $postTypeLabel = 'cortos';
                        $pageLink = '/cortos/';
                        break;
                    case '-60seg':
                        $postTypeLabel = '60seg.';
                        $pageLink = '/60seg/';
                        break;
                    case 'i-cortos':
                        $postTypeLabel = 'i-cortos';
                        $pageLink = '/i-cortos/';
                        break;
                    default:
                        //por default ponemos literal cortos (no debería de darse este caso...pero lo controlamos por si acaso)
                        $postTypeLabel = 'cortos';
                        $pageLink = '/cortos/';
                }
                $generoPost = get_post_meta($postId, 'genero', true);

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $post_thumb_id = NULL;
                if (has_post_thumbnail($postId)) {
                    $tmp_get_post_thumbnail_id = get_post_thumbnail_id($postId);
                    if (!empty($tmp_get_post_thumbnail_id)) {
                        $post_thumb_id = $tmp_get_post_thumbnail_id;
                    }
                }

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $td_temp_image_url = wp_get_attachment_image_src($post_thumb_id, 'td_324x235');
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

                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                $td_temp_image_url_218 = wp_get_attachment_image_src($post_thumb_id, 'td_218x150');
                if( (isset($td_temp_image_url_218[0])) && (!empty($td_temp_image_url_218[0])) ){
                    $thumbnailPost218 = $td_temp_image_url_218[0];
                }else{
                    $thumbnailPost218 = get_the_post_thumbnail_url($postId, 'thumbnail');
                }

                //Igual que el theme establecemos imágenes de "por defecto" (placeholder) para cuando un post no tiene "featured image"
                $defaultThumbnailPost = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_324x235.png';
                $defaultThumbnailPost_170 = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_100x70.png';

                switch ($filterValue) {

                    case 'mas_vistos':
                        $classMargen = ' margenTopCinco';
                        if(!empty(get_post_meta($postId, 'brightcove_views', true))){
                            $brightcoveViews = intval(get_post_meta($postId, 'brightcove_views', true));
                            if( ($brightcoveViews == 0) || ($brightcoveViews > 1) ){
                                $strViews = ' visualizaciones';
                            }else{
                                $strViews = ' visualización';
                            }
                        }else{
                            $brightcoveViews = 0;
                            $strViews = ' visualizaciones';
                        }

                        $valueForFilter = '
                        <span class="visualizaciones">
                            <strong>'.$brightcoveViews . '</strong>' .$strViews. '
                        </span>';

                        break;

                    case 'mas_votados':
                        $classMargen = ' margenTopCinco';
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
                        $valueForFilter = '
                        <span class="visualizaciones">
                            <strong>'.$rank . '</strong>' .$strViewsRank. '
                        </span>';
                        break;

                    case 'mas_valorados':

                        /* TODO - Herramienta de concursos */

                        $candidatoId = get_post_meta($postId, 'candidato_id', true);
                        if(isset($arrayInfoElementos[$candidatoId])){
                            $valoracion = $arrayInfoElementos[$candidatoId];
                            $numberStars = intval($valoracion);
                        }else{
                            $numberStars = 0;
                        }
                        $strStars = printStarsValorados($numberStars);
                        $valueForFilter = '<div class="td-review-final-star voc_widget-stars">';
                        $valueForFilter .= $strStars;
                        $valueForFilter .= '</div> ';

                        break;
                }

                if($index == 0){

                    if (has_post_thumbnail($postId)){
                        $infoImage = '<img 
                         width="324" 
                         height="235" 
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$thumbnailPost.'"
                         alt="" title="'.$tituloPost.'">';
                    }else{
                        $infoImage = '<img 
                         width="324" 
                         height="235" 
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$defaultThumbnailPost.'"
                         alt="" title="'.$tituloPost.'">';
                    }

                    //pintamos excerpt o sinopsis dependiendo de cual tenga valor
                    $excerpt = get_the_excerpt($postId);
                    if(!empty($excerpt)){
                        $excerpt = acortarFrase($excerpt,145) ;
                    }else{
                        $sinopsisPost = get_post_meta($postId, 'sinopsis', true);
                        if(!empty($sinopsisPost)){
                            $excerpt = acortarFrase($sinopsisPost,145) ;
                        }else{
                            $excerpt = '';
                        }
                    }

                    $widgetVocentoOutput .= '
                    <div class="td-block-span6">
                        <div class="td_module_4 td_module_wrap td-animation-stack">
                            <div class="td-module-image">
                                <div class="td-module-thumb">
                                    <a href="'.$linkPost.'" rel="bookmark" class="td-image-wrap" title="'.$tituloPost.'">
                                        '.$infoImage.'
                                        '.$videoInfo.'
                                    </a>
                                </div>                                
                                <a href="'.$pageLink.'" class="td-post-category">'.$postTypeLabel.'</a>
                            </div>
                            <h3 class="entry-title td-module-title">
                                <a href="'.$linkPost.'" rel="bookmark" title="'.$tituloPost.'">'.$tituloPost.'</a>
                            </h3>
                            <div class="td-module-meta-info">
                                <span class="td-post-author-name"><a href="#">'.$directorPost.'</a></span>   
                                ' .$valueForFilter. '              
                                <a class="entry-category genero">'.$generoPost.'</a>                                            
                            </div>
        
                            <div class="td-excerpt">
                                ' .$excerpt. '          
                            </div>     
                        </div>
                    </div> <!-- ./td-block-span6 -->';

                    $widgetVocentoOutput .= '<div class="td-block-span6">';

                }else{

                    if (has_post_thumbnail($postId)){
                        $infoImage = '<img 
                         width="100" 
                         height="70" 
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$thumbnailPost.'"       
                         srcset="'.$thumbnailPost_170.' 100w, '.$thumbnailPost218.' 218w"
                         sizes="(max-width: 100px) 100vw, 100px"
                         alt="" title="'.$tituloPost.'">';
                    }else{
                        $infoImage = '<img 
                         width="100"
                         height="70"
                         class="entry-thumb"
                         '.$styleOpacity.'
                         src="'.$defaultThumbnailPost_170.'"
                         alt="" title="'.$tituloPost.'">';
                    }

                    $widgetVocentoOutput .= '
                        <div class="td_module_6 td_module_wrap td-animation-stack">
                            <div class="td-module-image">
                                <div class="td-module-thumb">
                                    <a href="'.$pageLink.'" class="td-post-category">'.$postTypeLabel.'</a>
                                    <a href="'.$linkPost.'" rel="bookmark" class="td-image-wrap" title="'.$tituloPost.'">
                                        '.$infoImage.'
                                        '.$videoInfo.'
                                    </a>
                                </div>        
                            </div>
                            <div class="item-details">
                                <h3 class="entry-title td-module-title">
                                    <a href="'.$linkPost.'" rel="bookmark" title="'.$tituloPost.'">'.$tituloPost.'</a>
                                </h3>            
                                <div class="td-module-meta-info">
                                    <span class="td-post-author-name"><a>'.$directorPost.'</a></span>
                                    '.$valueForFilter.'										
                                    <a class="entry-category genero'.$classMargen.'">'.$generoPost.'</a>                                            
                                </div>
                            </div>
                        </div>';
                }
                $index++;
            }
            //wp_reset_postdata();

            $widgetVocentoOutput .= '</div> <!-- ./td-block-span6 -->';
            $widgetVocentoOutput .= '</div><!--./td-block-inner -->';
            $widgetVocentoOutput .= '</div><!--./td-block-row -->';
        }

        if($print){
            //primera página (para cuando el widget se pinta por prmera vez en el front)
            if($page == 1){
                $classCssPrev = ' ajax-page-disabled';
            }

            //última página (para cuando el widget se pinta por prmera vez en el front)
            if($numPages == $page){
                $classCssNext = ' ajax-page-disabled';
            }

            $widgetVocentoOutput .= '
            <div id="widget_destacados_vocento_paginator_'.$widgetId.'" class="td-next-prev-wrap">
                <a id="paginate-prev-'.$widgetId.'" style="cursor: pointer;" class="enlace-pagination-mod-destacados vocento-td-ajax-prev-page'.$classCssPrev.'" data-td_filter_value="'.$filterValue.'" data-widget-id="'.$widgetId.'"  >
                    <i class="td-icon-font td-icon-menu-left"></i>
                </a>
                <a id="paginate-next-'.$widgetId.'" style="cursor: pointer;" class="enlace-pagination-mod-destacados vocento-td-ajax-next-page'.$classCssNext.'" data-td_filter_value="'.$filterValue.'" data-widget-id="'.$widgetId.'"  >
                    <i class="td-icon-font td-icon-menu-right"></i>
                </a>
            </div>';
            $widgetVocentoOutput .= '</div><!-- ./td_block_wrap -->';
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