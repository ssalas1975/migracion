<?php
/**
 * Widget_Palmares - WP_Widget
 * User: Alejandro Fernández González
 * Date: 13/06/19
 * Time: 18:01
 */

class Widget_Palmares extends WP_Widget {

    /**
     * Constructor del Widget
     */
    public function __construct()
    {
        //Establecemos la info general del widget
        parent::__construct(
            'widget_palmares',
            __('Widget Palmares', 'widget_palmares_wp'),
            array('description' => __( 'Widget Palmares', 'widget_palmares_wp' ))
        );
    }

    /**
     * Backend del Widget -(generar form de configuración)
     */
    public function form( $instance ) {

        //Obtenemos la propiedades del widget para generar el <form> de configuración del widget en el backend
        if ( isset( $instance[ 'number_of_posts' ] ) ) {
            $numberOfPosts = $instance[ 'number_of_posts' ];
        }
        else {
            $numberOfPosts = __( '-1', 'widget_palmares_wp' );
        }

        if ( isset( $instance[ 'anio' ] ) ) {
            $anio = $instance[ 'anio' ];
        }
        else {
            $anio = __( 'Año', 'widget_palmares_wp' );
        }
        ?>
        <p>
            <label for="<?php echo $this->get_field_id( 'number_of_posts' ); ?>"><?php _e( 'Cantidad (IMPORTANTE: Dejar en blanco o valor -1 para mostrar todos'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'number_of_posts' ); ?>"
                   name="<?php echo $this->get_field_name( 'number_of_posts' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $numberOfPosts ); ?>"
            />
        </p>
        <p>
            <label for="<?php echo $this->get_field_id( 'anio' ); ?>"><?php _e( 'Año:' ); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id( 'anio' ); ?>"
                   name="<?php echo $this->get_field_name( 'anio' ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $anio ); ?>"
            />
        </p>
        <?php
    } //cierre de function form


    /**
     * Backend del Widget - Guardar la configuración del widget
     */
    public function update( $new_instance, $old_instance ) {
        //Actualizamos los datos del widget (desde el backend)
        $instance = array();
        $instance['number_of_posts'] = ( ! empty( $new_instance['number_of_posts'] ) ) ? strip_tags( $new_instance['number_of_posts'] ) : '-1';
        $instance['anio'] = ( ! empty( $new_instance['anio'] ) ) ? strip_tags( $new_instance['anio'] ) : '';
        return $instance;
    }


    /**
     * Frontend del Widget - Mostrar los datos en el frontal a partir de la configuración establecida en backend
     */
    public function widget($args, $instance)
    {
//        echo '<!-- WIDGET_PALMARES_PARAMS:';
//        var_dump($args);
//        echo ' -->';
//
//        echo '<!-- WIDGET_PALMARES_PARAMS:';
//        var_dump($instance);
//        echo ' -->';

        //Init de las propiedades necesarias para el widget (number_of_posts, anio)
        $numberOfPostsWidget = (!empty($instance['number_of_posts'])) ? strip_tags($instance['number_of_posts']) : '-1';
        $anioSelected = (!empty($instance['anio'])) ? strip_tags($instance['anio']) : date("Y");
        $imgUrl = getImageByAttachmentId(2096); //ico-FIB-neg.svg
        $imgUrlClaqueta = getImageByAttachmentId(2095); //claqueta.svg
        $imgUrlClaquetaEstrella = getImageByAttachmentId(2094); //claqueta-estrella.svg

        $argsAux = array(
            'posts_per_page' => 1,
            'post_type' => 'palmares',
            'post_status' => 'publish',
            'meta_query' => array(
                'relation' => 'AND',
                array(
                    'key' => 'es_ganador',
                    'value' => 1,
                    'compare' => '='
                ),
                array(
                    'key' => 'anio_concurso',
                    'value' => $anioSelected,
                    'compare' => '='
                )
            )
        );
        $queryAux = new WP_Query($argsAux);
        if ($queryAux->have_posts()) {
            while ($queryAux->have_posts()) {
                $queryAux->the_post();
                $premiosCombo = CFS()->get_field_info( 'titulo_premios_obtenidos' );
                $tiposC = CFS()->get_field_info( 'tipo_concurso_palmares' );
            }
            wp_reset_postdata();
        }

        $infoToprint = array();

        //Con este array podremos fijar el orden en el que se muestran los tipos de concursos (desde BACKEND-Settings)
        //$strTiposC = get_option('show_finalistas_tipos_array', '');
        //$arrTiposC = json_decode(htmlspecialchars_decode($strTiposC));
        //var_dump($arrTiposC);
        //var_dump($tiposC['options']['choices']);
        //exit;

        $arrTiposC = $tiposC['options']['choices'];
        if (!empty($arrTiposC)) {
            //if (!empty($strTiposC)) {
            //$arrTiposC = json_decode(htmlspecialchars_decode($strTiposC));
            foreach ($arrTiposC as $k => $v) {
                $tipoConcurso = $k;
                $nombreConcurso = $v;

                $infoToprint[$tipoConcurso]['title'] = $nombreConcurso;
                $infoToprint[$tipoConcurso]['premios'] = array();

                foreach ( $premiosCombo['options']['choices'] as $value => $label ) {

                    $premioActual = $value;
                    $premioActualTitle = $label;
                    $infoToprint[$tipoConcurso]['premios'][$premioActual]['count'] = 0;

                    //Generamos la consulta a partir de los datos seleccionados en el backend
                    $args = array(
                        'posts_per_page' => $numberOfPostsWidget,
                        'post_type' => 'palmares',
                        'post_status' => 'publish',
                        'meta_query' => array(
                            'relation' => 'AND',
                            array(
                                'key' => 'es_ganador',
                                'value' => 1,
                                'compare' => '='
                            ),
                            array(
                                'key' => 'tipo_concurso_palmares',
                                'value' => $tipoConcurso,
                                'compare' => '='
                            ),
                            array(
                                'key' => 'titulo_premios_obtenidos',
                                'value' => $premioActual,
                                'compare' => '='
                            ),
                            array(
                                'key' => 'anio_concurso',
                                'value' => $anioSelected,
                                'compare' => '='
                            )
                        ),
                        //'meta_key' => 'finalistas-metabox-' . $premioActual,
                        'meta_key' => 'palmares-metabox-' . $premioActual,
                        'orderby' => 'meta_value_num',
                        'order' => 'ASC'
                    );

                    if( (isset($_GET['debug'])) && ($_GET['debug'] == 'vocento') ){
                        echo '<!-- QUERY_VARS:';
                        var_dump($args);
                        echo ' -->';
                    }

                    //Ejecutamos la consulta
                    $query = new WP_Query($args);
                    if ($query->have_posts()) {

                        $countPosts = $query->post_count;

                        $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'] = array();
                        $infoToprint[$tipoConcurso]['premios'][$premioActual]['count'] = $countPosts;

                        //echo '<!-- count es:' . $countPosts . ' -->';

                        $indicepremios = 0;
                        while ($query->have_posts()) {

                            $query->the_post();
                            $postId = get_the_ID();

                            $tipos_concurso_palmares_post =  get_post_meta($postId, 'tipo_concurso_palmares', false);
                            $titulos_del_premio_combo_post = get_post_meta($postId, 'titulo_premios_obtenidos', false);

                            $arrayConcursosPremiosPost = array();
                            if ( (!empty($tipos_concurso_palmares_post)) && (!empty($titulos_del_premio_combo_post)) ) {
                                for($i = 0; $i < count($tipos_concurso_palmares_post); $i++) {
                                    $arrayConcursosPremiosPost[$tipos_concurso_palmares_post[$i]] = $titulos_del_premio_combo_post[$i];
                                }
                            }

                            if(  (array_key_exists($tipoConcurso, $arrayConcursosPremiosPost)) && ($arrayConcursosPremiosPost[$tipoConcurso] == $premioActual)  ){

                                $linkPostInfo = get_post_meta($postId, 'enlace_video', true);
                                $linkPost = $linkPostInfo['url'];
                                $linkPostText = $linkPostInfo['text'];
                                $linkPostTarget = $linkPostInfo['target'];

                                $textoPastilla = get_post_meta($postId, 'texto_pastilla', true);
                                $nombreDirector = get_post_meta($postId, 'nombre_director', true);
                                $duracion = get_post_meta($postId, 'duracion', true);
                                $duracion_seg = get_post_meta($postId, 'duracion_seg', true);
                                $visualizaciones = get_post_meta($postId, 'visualizaciones', true);
                                $es_persona = get_post_meta($postId, 'es_persona', true);
                                $mostrar_claqueta = get_post_meta($postId, 'mostrar_claqueta', true);
                                $nombre_video = get_post_meta($postId, 'nombre_video', true);
                                $valuesGeneros = CFS()->get('generos', $postId);
                                $formatVideo = get_post_format($postId);

                                $post_thumb_id = NULL;
                                if (has_post_thumbnail($postId)) {
                                    $tmp_get_post_thumbnail_id = get_post_thumbnail_id($postId);
                                    if (!empty($tmp_get_post_thumbnail_id)) {
                                        $post_thumb_id = $tmp_get_post_thumbnail_id;
                                    }
                                }

                                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                                $td_temp_image_url = wp_get_attachment_image_src($post_thumb_id, 'td_218x150');
                                if ((isset($td_temp_image_url[0])) && (!empty($td_temp_image_url[0]))) {
                                    $thumbnailPost = $td_temp_image_url[0];
                                } else {
                                    $thumbnailPost = get_the_post_thumbnail_url($postId, 'thumbnail');
                                }

                                //Obtenemos la imagen del post (de la misma forma que el theme Newspaper para respetar responsive y Desktop)
                                $td_temp_image_url_170 = wp_get_attachment_image_src($post_thumb_id, 'td_100x70');
                                if ((isset($td_temp_image_url_170[0])) && (!empty($td_temp_image_url_170[0]))) {
                                    $thumbnailPost_170 = $td_temp_image_url_170[0];
                                } else {
                                    $thumbnailPost_170 = get_the_post_thumbnail_url($postId, 'thumbnail');
                                }

                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['title_premio'] = $premioActualTitle;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['link_post'] = $linkPost;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['title_post'] = $linkPostText;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['target_post'] = $linkPostTarget;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['texto_pastilla_post'] = $textoPastilla;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['director_post'] = $nombreDirector;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['duracion_post'] = $duracion;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['duracion_seg_post'] = $duracion_seg;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['visualizaciones_post']= $visualizaciones;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['generos_post'] = $valuesGeneros;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['format_post'] = $formatVideo;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['has_post_thumbnail'] = has_post_thumbnail($postId);
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['thumbnail_post'] = $thumbnailPost;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['thumbnail_post_170'] = $thumbnailPost_170;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['es_persona'] = $es_persona;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['mostrar_claqueta'] = $mostrar_claqueta;
                                $infoToprint[$tipoConcurso]['premios'][$premioActual]['posts'][$indicepremios]['nombre_video'] = $nombre_video;

                                $indicepremios++;
                            }
                        }
                        wp_reset_postdata();
                    }
                }
            }
        }

        if( (isset($_GET['debug'])) && ($_GET['debug'] == 'vocento') ){
            echo '<!-- infoToprint:';
            var_dump($infoToprint);
            echo '-->';
        }

        //Generamos un id aleatorio para el bloque HTML
        $widgetId = rand();

        $widgetVocentoOutput = '';
        $widgetVocentoOutput .= '<div class="td_block_wrap td_block_7 td_block_widget td_uid_21_' . $widgetId . '_rand td-pb-border-top mas_vistos_fibabc td_block_template_1 td-column-1 td_block_padding"
        data-td-block-uid="td_uid_21_' . $widgetId . '">';
        $widgetVocentoOutput .= '<div class="td-block-title-wrap"></div>';
        $widgetVocentoOutput .= '<div id="td_uid_21_' . $widgetId . '" class="td_block_inner">';

        foreach($infoToprint as $clave => $valor){

            $tituloDelConcurso = strtoupper($infoToprint[$clave]['title']);
            $claveDelConcurso = $clave;
            $tituloConcursoPintado = false;
            $premios = $infoToprint[$clave]['premios'];
            //$printArrow = false;

            $widgetVocentoOutput .= '<div class="caja">';

            foreach($premios as $clavePremio => $valorPremio){

                $tituloPremioPintado = false;
                $postToPrint = $premios[$clavePremio]['posts'];
                $countPosts = $premios[$clavePremio]['count'];

                if( (isset($postToPrint)) && ($countPosts > 0) ){

                    //$printArrow = true;

                    if($tituloConcursoPintado == false){
                        $widgetVocentoOutput .= '
                            <div class="titulo-conjunto-premios" id="'.$claveDelConcurso.'" >
                                <span>
                                    <img src="' . get_site_url().$imgUrl .'">
                                    <span>' .$tituloDelConcurso. '</span>
                                </span>
                            </div>';
                        $tituloConcursoPintado = true;
                    }

                    $titlePremio = $premios[$clavePremio]['title_premio'];
                    $titlePremioAux = explode('_', $titlePremio);
                    $titlePremio = $titlePremioAux[0];

                    $index = 1;
                    //$classBordeado = 'item-bordeado';

                    foreach($postToPrint as $clavePost => $valorPost){

                        //$widgetVocentoOutput .= '<div class="td-block-span12 '.$classBordeado.' '.$claveDelConcurso.' '.$clavePremio.' ">';
                        $widgetVocentoOutput .= '<div class="td-block-span12 palmares '.$claveDelConcurso.' '.$clavePremio.' ">';

                        //pintamos el titulo del premio...
                        if($tituloPremioPintado == false){
                            if($titlePremio == 'Premio sin establecer'){
                                $widgetVocentoOutput .= '
                                <div class="titulo-premio padding-menor"></div>';
                            }else{
                                $widgetVocentoOutput .= '
                                <div class="titulo-premio '.$classBordeadoTitulo.' '.$claveDelConcurso.'" data-title-premio="'.$titlePremio.'" id="'.$clavePremio.'">
                                    <img src="' . get_site_url() . $imgUrlClaqueta . '" class="titulo-premio-icono"> 
                                     '.$titlePremio.'
                                </div>';
                                $tituloPremioPintado = true;
                            }

                            //$tituloPremioPintado = true;
                        }else{
                            $widgetVocentoOutput .= '
                            <div class="titulo-premio padding-menor"></div>';
                        }

                        //pintamos el post...
                        $linkPost = $postToPrint[$clavePost]['link_post'];
                        $targetPost = $postToPrint[$clavePost]['target_post'];
                        if ($targetPost == 'none') {
                            $linkPostTarget = '';
                        } else {
                            $linkPostTarget = 'target="' . $targetPost . '"';
                        }

                        $tituloPost = $postToPrint[$clavePost]['title_post'];
                        $textoPastillaPost = $postToPrint[$clavePost]['texto_pastilla_post'];
                        $directorPost = $postToPrint[$clavePost]['director_post'];
                        $duracionPost = $postToPrint[$clavePost]['duracion_post'];
                        $duracionSegPost = $postToPrint[$clavePost]['duracion_seg_post'];
                        $visualizacionesPost = $postToPrint[$clavePost]['visualizaciones_post'];
                        $generosPost = $postToPrint[$clavePost]['generos_post'];
                        $formatPost = $postToPrint[$clavePost]['format_post'];
                        $hasPostThumbnail = $postToPrint[$clavePost]['has_post_thumbnail'];
                        $thumbnailPost = $postToPrint[$clavePost]['thumbnail_post'];
                        $thumbnailPost170 = $postToPrint[$clavePost]['thumbnail_post_170'];
                        $mostrarClaqueta = $postToPrint[$clavePost]['mostrar_claqueta'];
                        $esPersona = $postToPrint[$clavePost]['es_persona'];
                        $nombreVideo = $postToPrint[$clavePost]['nombre_video'];


                        $strDirectorPost = '';
                        if(!empty($directorPost)){
                            $strDirectorPost = '
                            <span class="td-post-date">
                                <time class="entry-date updated td-module-date">' .$directorPost. '</time>
                            </span>';
                        }

                        $strVisualizacionesPost = '';
                        if (!empty($visualizacionesPost)) {
                            $strVisualizacionesPost = '
                            <span class="visualizaciones">
                                <strong>' . $visualizacionesPost . '</strong> visualizaciones
                            </span>';
                        }

                        if(!empty($textoPastillaPost)){
                            $textoPastillaPost = '<a class="td-post-category td-post-category-palmares">' .$textoPastillaPost. '</a>';
                        }

                        $strGeneros = '';
                        if (!empty($generosPost)) {
                            $indexGeneros = 0;
                            foreach ($generosPost as $item) {
                                if ($indexGeneros < 2) {
                                    $itemGenero = strtoupper($item);
                                    $strGeneros .= '<a class="entry-category genero genero-en-linea">' . $itemGenero . '</a>';
                                }
                                $indexGeneros++;
                            }
                        }

                        $strVideoFormatSpan = '';
                        if ($formatPost == 'video') {
                            $strVideoFormatSpan = '
                            <span class="td-video-play-ico td-video-small">
                               <img 
                                   width="40" 
                                   height="40" 
                                   class="td-retina td-animation-stack-type0-2" 
                                   src="' . get_site_url() . '/wp-content/themes/Newspaper/images/icons/ico-video-large.png" 
                                   alt="video">
                            </span>';
                        }

                        //Igual que el theme establecemos imágenes de "por defecto" (placeholder) para cuando un post no tiene "featured image"
                        $defaultThumbnailPost = get_site_url() . '/wp-content/themes/Newspaper/images/no-thumb/td_218x150.png';
                        if ($hasPostThumbnail) {
                            $strThumbnail = '<img 
                             width="218"
                             height="150"
                             class="entry-thumb"
                             src="' . $thumbnailPost . '"
                             srcset="' . $thumbnailPost . ' 218w, ' . $thumbnailPost170 . ' 100w"
                             sizes="(max-width: 218px) 100vw, 218px"
                             alt="" title="' . $tituloPost . '">';
                        } else {
                            $strThumbnail = '<img 
                             width="218"
                             height="150"
                             class="entry-thumb"
                             src="' . $defaultThumbnailPost . '"
                             alt="" title="' . $tituloPost . '">';
                        }

                        if ($mostrarClaqueta == '1') {
                            $stringMetaInfoVideo = '';
                            $htmlClaqueta = '<img class="img-claqueta-palmares" src="' . get_site_url() . $imgUrlClaquetaEstrella . '">';
                            $extraCssClass = ' td-module-autor';
                        }else{
                            if (!empty($nombreVideo)) {
                                if ($esPersona == '1') {
                                    $stringMetaInfoVideo = '<strong>' . $nombreVideo . '</strong>';
                                    $stringMetaInfoVideo = 'Por: ' . $stringMetaInfoVideo;
                                } else {
                                    $stringMetaInfoVideo = '';
                                }
                            } else {
                                $stringMetaInfoVideo = '';
                            }
                            $htmlClaqueta = '';
                            $extraCssClass = '';
                        }

                        $linkPostHref = '';
                        if (!empty($linkPost)) {
                            $linkPostHref = 'href="' .$linkPost. '"';
                        }

                        $widgetVocentoOutput .= '
                        <div class="wpb_wrapper td_block_wrap td_block_wrap_palmares  vc_raw_html td_uid_14_5d07a7f4a38b5'.$index.'_rand bordeado_' .$index. ' count_' .$countPosts. '">
                            <div class="td-fix-index">
                                <div class="td_module_10 padding_bottom_5 td_module_wrap td-animation-stack">
                                    <div class="td-module-thumb">
                                        ' .$textoPastillaPost. '
                                        <a '.$linkPostHref . ' ' .$linkPostTarget.' rel="bookmark" class="td-image-wrap" title="'.$tituloPost.'">
                                            ' .$strThumbnail. '
                                            '.$strVideoFormatSpan.'
                                        </a>
                                    </div>            
                                    <div class="item-details">
                                        '.$htmlClaqueta.'  
                                        <h3 class="entry-title td-module-title ' .$extraCssClass. '"> 
                                            <a '.$linkPostHref . ' ' .$linkPostTarget.' rel="bookmark" title="'.$tituloPost.'">
                                            '.$tituloPost.'
                                            </a>
                                        </h3>
                                        <div class="td-module-meta-info">
                                            <span class="td-post-pelicula">
                                            ' . $stringMetaInfoVideo . '  
                                            </span>                     
                                            ' . $strDirectorPost;

                                        if ($mostrarClaqueta != '1') {
                                            $widgetVocentoOutput .= '<div class="stats stats-palmares">';

                                            $widgetVocentoOutput .= '
                                                <span class="votos">
                                                    <strong>' . $duracionPost . ':' . $duracionSegPost . '</strong> min. 
                                                </span>
                                                '. $strVisualizacionesPost;

                                            $widgetVocentoOutput .= '</div>';
                                        }

                                        $widgetVocentoOutput .= '
                                            '.$strGeneros.'
                                        </div><!-- ./td-module-meta-info -->
                                        <div class="td-excerpt"></div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                        $widgetVocentoOutput .= '</div><!-- ./td-block-span12-->';
                        $index++;
                    }
                }
            }

            $widgetVocentoOutput .= '</div><!-- ./caja -->';

            //if($printArrow){
                //En Palmarés no se ha pedido que haya anchorUp (ni filters)
                //$widgetVocentoOutput .= '<a class="anchorUp" href="#'.$claveDelConcurso.'"><i class="fa fa-arrow-up"></i></a>';
            //}
        }
        $widgetVocentoOutput .= '</div><!-- ./td_block_inner ./td-column-1 --></div><!-- ./td_block_wrap -->';
        echo $widgetVocentoOutput;
    } //cierre de function widget
} //cierre de la clase
?>