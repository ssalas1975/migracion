<?php
/**
 * The single post loop Default template
 **/

if (have_posts()) {
    the_post();

    $mediaVotes = 0;
    $dataToShow = array('cortometrajes', 'i-cortos', '-60seg');
    $postTypeName = get_post_type(get_the_ID());
    if(in_array($postTypeName, $dataToShow)){

        $jsonHcResponse = getMasValorados($postTypeName);
        $apiHcData = $jsonHcResponse[0]['options'];
        $candidatoId = get_post_meta(get_the_ID(), 'candidato_id', true);

        if(!empty($candidatoId)){
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));

            if(isset($apiHcData[$key])){
                $mediaVotes = intval($apiHcData[$key]['media_votes']);
            }
        }
    }

    $td_mod_single = new td_module_single($post);
    ?>
    <article id="post-<?php echo $td_mod_single->post->ID;?>" class="<?php echo join(' ', get_post_class());?>" <?php echo $td_mod_single->get_item_scope();?>>
        <div class="td-post-header post-video-detail">
            <?php
            $postType = get_post_type($postId);
            switch($postType){
                case 'cortometrajes':
                    $label = 'cortometrajes';
                    $linkText = 'cortos';
                    break;
                case 'i-cortos':
                    $label = 'i-cortos';
                    $linkText = 'i-cortos';
                    break;
                case '-60seg':
                    $label = '-60seg';
                    $linkText = '60seg';
                    break;

                default:
                    $label = 'cortometrajes';
                    $linkText = 'cortos';
                    break;
            }
            ?>
            <ul class="td-category">
                <li class="entry-category tipo"><a href="/<?php echo $linkText; ?>/"><?php echo $label; ?></a></li>
                <li class="entry-category entry-category-con-hover categoria"><a rel="nofollow" href="/listados/?categoria=<?php echo get_post_meta(get_the_ID(), 'categoria', TRUE);?>"><?php echo get_post_meta(get_the_ID(), 'categoria', TRUE);?></a></li>
                <?php
                $valuesGeneros= CFS()->get('genero');
                $indexGeneros = 0;
                foreach ($valuesGeneros as $key => $label) {
                    if($indexGeneros < 2){
                        echo '<li class="entry-category entry-category-con-hover categoria"><a rel="nofollow" href="/listados/?genero='.$key. '">' . $label . '</a></li>';
                    }
                    $indexGeneros++;
                }

                if (get_post_meta(get_the_ID(), 'estrenado_en_espana', TRUE) === '1') {
                    echo '<li class="entry-category"><a rel="nofollow" href="/listados/?estrenado_en_espana=1" class="noestrenado">No estrenado en España</a></li>';
                }

//                $editado_con_kinemaster = get_post_meta(get_the_ID(), 'editado_con_kinemaster', TRUE);
//                if($editado_con_kinemaster == true){
//                    echo '<li class="entry-category"><a href="" class="pastilla-dotted">KINEMASTER</a></li>';
//                }

                $es_finalista = get_post_meta(get_the_ID(), 'es_finalista', TRUE);
                if($es_finalista == true){
                    echo '<li class="entry-category" id="li-es-finalista"><a rel="nofollow" href="' . get_site_url() . '/finalistas/" class="enlace-es-finalista">FINALISTA</a></li>';
                }

                $es_palmares = get_post_meta(get_the_ID(), 'es_palmares', TRUE);
                if($es_palmares == true){
                    echo '<li class="entry-category" id="li-es-finalista"><a rel="nofollow" href="' . get_site_url() . '/palmares/" class="enlace-es-finalista">PALMARÉS</a></li>';
                }
                ?>
            </ul>

            <header class="td-post-title">
                <?php
                $valuesPremios = CFS()->get('premios');
                if( (isset($valuesPremios)) && (count($valuesPremios) > 0) ) {
                    $imgUrl = getImageByAttachmentId(2095); //claqueta.svg
                    foreach ($valuesPremios as $key => $labelPremio) {
                        ?>
                        <div class="titulo-premio titulo-premio-detalle-video">
                            <img src="<?php echo get_site_url() . $imgUrl; ?>"
                                 class="titulo-premio-icono detalle-de-video">
                            <?php echo $labelPremio; ?>
                        </div>
                        <?php
                    }
                    echo '<div class="clearfix"></div>';
                }
                ?>

                <?php echo $td_mod_single->get_title();?>

                <?php if (!empty($td_mod_single->td_post_theme_settings['td_subtitle'])) { ?>
                    <p class="td-post-sub-title"><?php echo $td_mod_single->td_post_theme_settings['td_subtitle'];?></p>
                <?php } ?>

                <div class="td-module-meta-info">
                    <span>Director/a:</span> [ <?php echo get_director(get_the_ID()); ?> ]
                </div>
            </header>

        </div>

        <?php echo $td_mod_single->get_social_sharing_top();?>

        <?php
        $showEnv = get_option( 'show_environment', '');
        if($showEnv == 'PRO'){
            $dataVocVPAccount = 'data-voc-video-player-accountname="abc"';
            $dataVocVPId = 'data-voc-video-player-playerid="Bki6qnWf"';
            $dataVocVPBumperId = 'data-voc-video-player-bumperid="6200235293001"';
        }else{
            $dataVocVPAccount = 'data-voc-video-player-accountname="dts"';
            $dataVocVPId = 'data-voc-video-player-playerid="default"';
            $dataVocVPBumperId = 'data-voc-video-player-bumperid=""';
        }
        ?>
        <div class="td-post-content video-detail">
            <!-- @@@ BEGIN BRIGHTCOVE PLAYER @@@-->
            <div class="video-player"
                 data-voc-video-player
                 data-voc-video-player-source="brightcove"
                 <?php echo $dataVocVPId; ?>
                 <?php echo $dataVocVPAccount; ?>
                 <?php echo $dataVocVPBumperId; ?>
                 data-voc-video-player-videoid="<?php echo get_post_meta(get_the_ID(), 'brightcove_id', TRUE); ?>"
                 data-voc-video-player-autoplay="true"
                 data-voc-video-player-muted="true"
                 data-voc-video-player-poster="<?php echo the_post_thumbnail_url(); ?>"
            >
                <?php if ( has_post_thumbnail() ) { ?>
                    <?php echo the_post_thumbnail(); ?>
                    <!--<span class="boton-video">
                        <span class="icono"><svg viewBox="0 0 24 24"><path d="M8,5.14V19.14L19,12.14L8,5.14Z"></path></svg></span>
                    </span>-->
                <?php } ?>
            </div>
            <!-- @@@ END BRIGHTCOVE PLAYER @@@-->

            <!-- Ficha Video -->
            <div class="video-valora td-pb-span6">

                <input type="hidden" value="<?php echo fibabc_getUserIpAddr(); ?>" id="wpIP" />
                <input type="hidden" value="<?php echo get_post_meta(get_the_ID(), 'candidato_id', TRUE);?>" id="candidatoID" />
                <input type="hidden" value="<?php echo get_option('show_id_concurso_hc');?>" id="concursoId" />
                <input type="hidden" value="<?php echo get_option('show_url_concurso_hc');?>" id="urlConcursos" />

                <div id="votesMessages" class="video-alert-messages" role="alert" ></div>

                <table class="td-review valora-cuadro" >
                    <tbody>
                    <tr class="td-review-footer rate_stars">
                        <td class="td-review-summary ancho100 valora-borde" >
                            <div class="td-review-summary-content valora-content">
                                <ul class="valora-ul">
                                    <li class="valora-tipo">
                                        <span class="valora-partes">
                                            <span class="valora-estilo">
                                                <strong class="color-rojo">VOTA </strong>este corto
                                            </span>
                                        </span>
                                        <span class="valora-partes">
                                             <div id="imgLoading"></div>
                                              <span id="starsSpan">
                                                  <span class="corchetes">[</span>
                                                      <a class="td-icon-star-link-vote" data-score="1" ><em class="td-icon-star-empty color-rojo" ></em></a>
                                                      <a class="td-icon-star-link-vote" data-score="2" ><em class="td-icon-star-empty color-rojo" ></em></a>
                                                      <a class="td-icon-star-link-vote" data-score="3" ><em class="td-icon-star-empty color-rojo" ></em></a>
                                                      <a class="td-icon-star-link-vote" data-score="4" ><em class="td-icon-star-empty color-rojo" ></em></a>
                                                      <a class="td-icon-star-link-vote" data-score="5" ><em class="td-icon-star-empty color-rojo" ></em></a>
                                                  <span class="corchetes">]</span>
                                              </span>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="contenedor-captcha">
                                <?php
                                //Key valida para DES+PRO
                                $siteKey = '6Let46YUAAAAAMtkRBVckv-VfU_HIZKG7O5bl6tP';
                                ?>
                                <div class="g-recaptcha"
                                     data-sitekey="<?php echo $siteKey; ?>"
                                     data-callback="recaptchaVoteCallback"
                                     data-expired-callback="recaptchaExpiredCallback"
                                     style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0;">
                                </div>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <table class="td-review">
                    <tbody>
                    <tr class="td-review-footer rate_stars">
                        <td class="td-review-summary">
                            <div class="td-review-summary-content">
                                <ul>
                                    <?php
                                    $analytics = getAnalyticUniqueVideoBC(get_post_meta(get_the_ID(), 'brightcove_id', TRUE));
                                    $video_view = 0;
                                    if (isset($analytics['items'][0]['video_view'])) {
                                        $video_view = $analytics['items'][0]['video_view'];
                                    }

                                    $showCopa = get_option( 'show_copa', '');
                                    $showCopa = (int)$showCopa;
                                    if( (isset($showCopa) && !empty($showCopa)) && ($video_view > $showCopa) ){
                                        echo '<div id="content-copa"><div id="copa"><strong>Más de 1000</strong> visualizaciones</div></div>';
                                    }
                                    ?>
                                    <li class="reproducciones">
                                        Se ha visto: <strong><?php echo $video_view; ?></strong> <?php if($video_view == 1) { echo 'vez'; } else { echo 'veces'; } ?>
                                    </li>
                                    <li class="votos">Votos acumulados: <strong id="votosAcumulados" ></strong></li>
                                </ul>
                            </div>
                        </td>
                        <td class="td-review-score">
                            <div class="td-review-overall">
                                <div id="valoracionesAcumuladas" class="td-review-final-score">
                                    <?php echo $mediaVotes; ?>
                                </div>
                                <div class="td-review-final-star stars-valoraciones">
                                    <?php
                                    $strStars = printStarsValorados($mediaVotes);
                                    echo $strStars;
                                    ?>
                                </div>
                                <span>PUNTUACIÓN <br> MEDIA VOTANTES</span>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
                <?php
                $critica = get_post_meta(get_the_ID(), 'opinion_critica', TRUE);
                if(!empty($critica)) {
                    ?>
                    <table class="td-review" >
                        <tbody>
                        <tr >
                            <td class="td-review-summary" style="border: 0px solid white; margin: 0px; padding: 0px; font-size: 14px !important">
                                <div style="padding: 20px;"><strong>Opinión de la crítica de ABC:</strong><br>
                                    <?php echo $critica; ?>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    <?php
                }
                ?>
            </div>
            <ul class="video-ficha td-pb-span6">
                <li><strong>Sinopsis:</strong> <?php echo get_post_meta(get_the_ID(), 'sinopsis', TRUE);?></li>
                <hr>
                <li><strong>Duración:</strong>
                    <?php
                    $formato = 'seg.';
                    $duracionM = get_post_meta(get_the_ID(), 'duracion', TRUE);
                    if ($duracionM !== '00' && $duracionM !== '') {
                        $formato = 'min.';
                    }
                    echo get_post_meta(get_the_ID(), 'duracion', TRUE) . ':' . get_post_meta(get_the_ID(), 'duracion_seg', TRUE) . ' ' . $formato;
                    ?>
                </li>
                <li>
                    <strong>País de Producción:</strong>
                    <?php
                    $valuesPaises = CFS()->get('pais');
                    $countPaises = count($valuesPaises);
                    $i = 1;
                    foreach ($valuesPaises as $key => $label) {
                        $strComaAndSpace = '';
                        if($i < $countPaises){
                            $strComaAndSpace = ' / ';
                        }
                        echo '<a href="/listados/?pais='.$key.'" class="enlace-pais">' . $label . '</a>' . $strComaAndSpace;
                        $i++;
                    }
                    ?>
                </li>
                <?php
                if(!empty(get_post_meta(get_the_ID(), 'reparto', true))){
                    ?>
                    <li><strong>Reparto:</strong> <?php echo get_post_meta(get_the_ID(), 'reparto', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'guion', true))){
                    ?>
                    <li><strong>Guión:</strong> <?php echo get_post_meta(get_the_ID(), 'guion', true); ?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'director_de_fotografia', true))){ ?>
                    <li><strong>Dirección de Fotografía:</strong> <?php echo get_post_meta(get_the_ID(), 'director_de_fotografia', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'musica', true))){ ?>
                    <li><strong>Música:</strong> <?php echo get_post_meta(get_the_ID(), 'musica', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'productora', true))){ ?>
                    <li><strong>Productora:</strong> <?php echo get_post_meta(get_the_ID(), 'productora', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'distribucion', true))){ ?>
                    <li><strong>Distribución:</strong> <?php echo get_post_meta(get_the_ID(), 'distribucion', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'fecha_estreno', true))){ ?>
                    <li><strong>Fecha de Estreno:</strong> <?php echo get_post_meta(get_the_ID(), 'fecha_estreno', true);?>
                    </li>
                <?php } ?>

                <?php if(!empty(get_post_meta(get_the_ID(), 'nacionalidad_director', true))){ ?>
                    <li><strong>Nacionalidad del director o directores:</strong> <?php echo get_post_meta(get_the_ID(), 'nacionalidad_director', true);?>
                    </li>
                <?php } ?>
            </ul>
            <?php //echo $td_mod_single->get_content();?>
        </div>

        <footer>
            <?php echo $td_mod_single->get_post_pagination();?>
            <?php echo $td_mod_single->get_review();?>
            <?php echo $td_mod_single->get_social_sharing_bottom();?>
            <?php echo $td_mod_single->get_next_prev_posts();?>
            <?php echo $td_mod_single->get_author_box();?>
            <?php echo $td_mod_single->get_item_scope_meta();?>
        </footer>
        <!-- @@@ BEGIN COMMENTS 2019 @@@ -->
        <section id="disqus_thread" class="comentarios comentarios-noticia" name="comentarios">
            <div class="voc-comments-title collapsed" aria-expanded="false">
                    <span data-voc-vtm-id="btncomentar"
                          data-voc-vtm-info="mas-comentarios"
                          data-voc-comments-count="<?php echo get_the_ID(); ?>"
                          data-voc-comments-count-zero-text="Deja tu comentario"
                          data-voc-comments-count-show-zero="false"
                          data-voc-comments-count-with-literal="true"
                          data-voc-comments-count-action="abc:comments:count">
                        Comentarios
                    </span>
                <span class="icono ver-comentarios" data-voc-vtm-id="btncomentar" data-voc-vtm-info="mas-comentarios">
                        <svg viewbox="0 0 24 24">
                            <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"></path>
                        </svg>
                    </span>
            </div>
            <div id="comments-container" data-voc-comments
                 data-voc-comments-stream-id="<?php echo get_the_ID(); ?>"
                 data-voc-comments-section="fibabc"
                 data-voc-comments-template-name="abc2017"
                 data-voc-comments-template="vocento.config.nibara.comments.abc2017"
                 data-voc-comments-view-ondemand
                 data-voc-comments-enabled-shared-providers="facebook"></div>
        </section>
        <!-- @@@ END COMMENTS 2019 @@@ -->
    </article> <!-- /.post -->
    <?php echo $td_mod_single->related_posts();?>
    <?php
} else {
    //no posts
    echo td_page_generator::no_posts();
}