<?php if (!defined('FW')) die('Forbidden'); ?>

<?php
$concurso = get_term_by("term_id",$atts["premio"],'premio')->slug;
$candidates  = jevelin_vcsc_get_candidates_by_premio($atts["premio"]);
$is_profesional_sala = get_term_by("term_id",$atts["premio"],'premio')->slug == PROFESIONAL_SALA_SLUG;

if(!count($candidates)){
    echo "No hay candidatos";
    return;
}

?>

<div class="fw-row">
<?php
$count = 0;
foreach($candidates as $candidate){
    if($count % 4 == 0){
        ?>
        </div>
        <div class="fw-row">
        <?php
    }
    ?>

    <div class="sh-column candidate-grid-item  fw-col-xs-12 tarjeta-restaurante fw-col-sm-3 sh-column-mobile-padding sh-animated fadeIn" data-wow-duration="2s" >
        <div class="sh-column-wrapper grid-column-wrapper">

            <div class="sh-single-image  ">
                <div class="sh-element-margin">
                        <div class="sh-single-image-container">
                            <a href="<?php echo get_permalink($candidate) ?>">
                                <img loading="lazy" class="sh-image-url" src="<?php echo get_the_post_thumbnail_url($candidate,"grid-candidate")?>" alt="<?php echo $candidate->post_title ?>">
                            </a>
                        </div>
                </div>
            </div>

            <div  class="sh-text-block restaurante candidate-grid-title">
                <p style="text-align: center; font-weight: bold;">
                    <a href="<?php echo get_permalink($candidate) ?>"><?php echo $candidate->post_title ?></a>
                </p>
            </div>

            <?php if($is_profesional_sala){ ?>
            <div  class="sh-text-block candidate-grid-restaurante">
	            <p style="text-align: center; font-weight: 400;">
                    <a href="<?php echo get_permalink($candidate) ?>">
                        <?php echo get_post_meta($candidate->ID,"nombre_restaurante", true)?>
                    </a>
                </p>
            </div>
            <?php } ?>

            <?php
              if($concurso == 'candidatos'){
            ?>
            <div  class="sh-text-block candidate-grid-link">
                <p style="text-align: center; font-weight: regular;">
                    <a href="<?php echo get_permalink($candidate) ?>">Ficha técnica</a>
                </p>
            </div>
            <div  class="sh-button-container  vote-button-container sh-button-style-1">
                <div class="sh-element-margin">
                     <?php if(vcsc_contest_is_open()) {?>

                    <div class="sh-button sh-button-medium vote-button loading"
                    data-contest="<?php echo get_gec_contest_id($candidate->ID)?>"
                    data-candidate="<?php echo get_post_meta($candidate->ID, 'id_gce', true)?>"
                    >
                        <span class="sh-button-text vote-button-text"></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php
              }else{
            ?>
            <div  class="sh-text-block candidate-grid-link">
                <p style="text-align: center; font-weight: regular;">
                    <a href="<?php echo get_permalink($candidate) ?>">Ver ficha técnica</a>
                </p>
            </div>
            <?php
              }
            ?>
            <!--<div  class="sh-text-block candidate-grid-link">
                <p style="text-align: center; font-weight: regular;">
                    <a href="<?php //echo get_permalink($candidate) ?>">Ficha Técnica</a>
                </p>
            </div>-->



            <!--<div  class="sh-button-container  vote-button-container sh-button-style-1">
                <div class="sh-element-margin">
                     <?php if(vcsc_contest_is_open()) {?>

                    <div class="sh-button sh-button-medium vote-button loading"
                    data-contest="<?php echo get_gec_contest_id($candidate->ID)?>"
                    data-candidate="<?php echo get_post_meta($candidate->ID, 'id_gce', true)?>"
                    >
                        <span class="sh-button-text vote-button-text"></span>
                    </div>
                    <?php } ?>
                </div>
            </div>-->
        </div>
    </div>

<?php
$count++;
}
?>
 </div>
