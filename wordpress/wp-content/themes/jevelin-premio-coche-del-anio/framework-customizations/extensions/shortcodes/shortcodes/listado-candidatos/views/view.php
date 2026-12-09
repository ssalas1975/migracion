<?php if (!defined('FW')) die('Forbidden'); ?>

<?php
$concurso = get_term_by("term_id",$atts["premio"],'premio')->slug;
$listtitle = $atts["listtitle"];
$columgrid = $atts["columgrid"];
$subtitulo_candidato = $atta["subtitulo_candidato"];
$candidates  = jevelin_vcsc_get_candidates_by_premio($atts["premio"]);
// $is_profesional_sala = get_term_by("term_id",$atts["premio"],'premio')->slug == PROFESIONAL_SALA_SLUG;

if(!count($candidates)){
    echo "No hay candidatos";
    return;
}

?>

<div class="voc-top100-container is-loading">

    <div class="voc-title-adon">
        <span class="voc-title-value"><?php echo $listtitle; ?></span>
    </div>

    <div class="voc-top100-filters">
        <div class="voc-top100-filters-left">
            <div class="voc-top100-search-wrapper">
                <input type="text" class="voc-top100-buscador" />
                <span class="voc-top100-btn-clear">Borrar</span>
            </div>
            <button class="voc-top100-btn-search" tabindex="-1" aria-hidden="true"><i class="fa fa-search"></i></button>
        </div>
        <div class="voc-top100-sort-wrapper">
            <span class="voc-top100-sort-label">Ordenar:</span>
            <button class="voc-top100-btn-sort asc active" data-sort="asc">A - Z</button>
            <button class="voc-top100-btn-sort desc" data-sort="desc">Z - A</button>
        </div>
    </div>

    <div class="voc-top100-results-info" style="display:none;">
        Se han encontrado <span class="voc-top100-results-highlight"><span class="voc-top100-results-count">0</span>
            resultados.</span>
    </div>

    <div class="voc-top100-loader">
        <i class="fa fa-circle-o-notch fa-spin"></i>
    </div>
    <?php
      $candidates_data = array();

      if($atts["premio"] == '12' || $atts["premio"] == '13'){
        foreach($candidates as $candidate){

          $nombre_candidato = get_post_meta($candidate->ID,'nombre_candidato',true);
          $subtitulo_candidato = get_post_meta($candidate->ID,'subtitulo_candidato',true);
          $url_img = get_the_post_thumbnail_url($candidate->ID, 'full');

          $winneryear = get_post_meta($candidate->ID, 'winneryear', true);
          $titulo = get_post_meta($candidate->ID, 'titulo', true);
          $subtitulo = get_post_meta($candidate->ID, 'subtitulo', true);
          $descripcion = get_post_meta($candidate->ID, 'descripcion', true);

          $re = '/http(.+?)\\/wp-content/m';
          $subst = '';
          $url_img = '/wp-content'.preg_replace($re, $subst, $url_img);

          $data_candidate = false;
          $data_contest = 0;
          if(vcsc_contest_is_open()) {
            $data_candidate = get_post_meta($candidate->ID, 'id_gce', true);
            $data_contest=get_gec_contest_id($candidate->ID);
          }


          $candidates_data[] = array(
              'historico' => '0',
              'winneryear' => $winneryear,
              'titulo' => $titulo,
              'subtitle' => $subtitulo,
              'descripcion' => $descripcion,
              'foto' => $url_img,
              'link' => get_permalink($candidate->ID)
          );

        }

      }else{
        foreach($candidates as $candidate){

          $nombre_candidato = get_post_meta($candidate->ID,'nombre_candidato',true);
          $subtitulo_candidato = get_post_meta($candidate->ID,'subtitulo_candidato',true);
          $url_img = get_the_post_thumbnail_url($candidate->ID, 'full');

          $re = '/http(.+?)\\/wp-content/m';
          $subst = '';
          $url_img = '/wp-content'.preg_replace($re, $subst, $url_img);

          $data_candidate = false;
          $data_contest = 0;
          if(vcsc_contest_is_open()) {
            $data_candidate = get_post_meta($candidate->ID, 'id_gce', true);
            $data_contest=get_gec_contest_id($candidate->ID);
          }


          $candidates_data[] = array(
              'historico' => '1',
              'id' => $candidate->ID,
              'data_candidate' => $data_candidate,
              'data_contest' => $data_contest,
              'concurso' => $concurso,
              'nombre' => $nombre_candidato,
              'foto' => $url_img,
              'subtitle' => $subtitulo_candidato,
              'link' => get_permalink($candidate->ID)
          );

        }
      }

    ?>

    <div class="voc-top100-grid columns-<?php echo $columgrid; ?>" style="--desktop-cols: <?php echo $columgrid; ?>;" data-candidates='<?php echo esc_attr(json_encode($candidates_data)); ?>' data-badge-url='http:ytryrtyrytyrt.com'>
        <!-- JS renders cards here -->
    </div>

</div>
