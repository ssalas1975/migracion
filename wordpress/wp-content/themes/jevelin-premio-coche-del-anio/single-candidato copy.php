<?php
/*
** Single Candidate
*/

$class = '';
if( function_exists('fw_ext_page_builder_is_builder_post') && !fw_ext_page_builder_is_builder_post( get_queried_object_id() ) ) {
	$class = ' page-default-content';
}
get_header(); 
$is_profesional_sala = gec_is_profesional_sala(get_the_ID());
?>

<div
  id="content"
  class="single-candidate page-content <?php if( isset($layout_sidebar) && $layout_sidebar ) : ?>content-with-<?php echo esc_attr( $layout_sidebar ); endif; ?><?php echo esc_attr( $class ); ?>"
>
  <?php
			while ( have_posts() ) : the_post();?>

  <section
    class="sh-section candidate-title-section fw-main-row sh-section-visibility-everywhere"
  >
    <div class="sh-section-container container">
      <div class="fw-row">
        <div class="sh-column fw-col-xs-12">
          <div class="sh-column-wrapper">
            <div class="sh-empty-space"></div>

            <div
              class="sh-heading sh-heading-style1 sh- fadeIn animated"
              data-wow-duration='"2s"'
              style="visibility: visible; animation-name: fadeIn"
            >
              <h1 class="sh-heading-content size-custom candidate-title">
                <span style="text-align: center"
                  ><?php echo get_the_title() ?></span
                >
              </h1>
            </div>


            <?php if($is_profesional_sala){ ?>
            <div
              class="sh-heading sh-heading-style1 sh- fadeIn animated"
              data-wow-duration='"2s"'
              style="visibility: visible; animation-name: fadeIn"
            >
              <h1 class="sh-heading-content categoria size-custom candidate-restaurante">
                <span style="text-align: center"
                  ><?php echo get_post_meta(get_the_ID(),'nombre_restaurante',true);?></span
                >
              </h1>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="main sh-section fw-main-row sh-section-visibility-everywhere">
    <div class="sh-section-container container candidate">
      <div class="fw-row">
        <div class="sh-column fw-col-xs-12 fw-col-sm-8">
          <div class="sh-column-wrapper">
            <div class="sh-single-image">
              <div class="sh-element-margin">
                <div class="sh-single-image-container">
                  <a href="" rel="lightbox">
                    <img class="sh-image-url" src="<?php echo get_the_post_thumbnail_url(get_the_ID(),"candidate-single")?>"
                    alt="<?php echo get_the_title()?>" />
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div
          class="tabs-wrapper sh-column fw-col-xs-12 fw-col-sm-4 sh-column-mobile-padding"
        >
          <div class="sh-column-wrapper">
            <div id="tabs" class="sh-tabs sh-tabs-style1">
              <!-- Tabs -->
              <ul
                class="nav nav-tabs sh-tabs-filter sh-noselect"
                role="tablist"
              >
                <li role="presentation" class="active">
                  <a
                    href="#tab-data"
                    role="tab"
                    data-toggle="tab"
                    aria-expanded="true"
                  >
                    <span class="sh-tabs-icon">
                      <i class="ti-receipt"></i>
                    </span>
                    <?php echo (($is_profesional_sala)? "EL PROFESIONAL":"RESTAURANTE")?>
                  </a>
                </li>
                <li role="presentation" class="">
                  <a
                    href="#tab-location"
                    role="tab"
                    data-toggle="tab"
                    aria-expanded="false"
                  >
                    <span class="sh-tabs-icon">
                      <i class="ti-map-alt"></i>
                    </span>

                    LOCALIZACIÓN
                  </a>
                </li>
              </ul>

              <!-- Content -->
              <div class="tab-content">
                <div
                  role="tabpanel"
                  class="tab-pane fade active in"
                  id="tab-data"
                >
                  <p>
                    <?php echo get_the_content()?>
                  </p>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="tab-location">
                  <?php 
                  $provincia = get_post_meta(get_the_ID(),'provincia',true);
                  if($provincia){ ?>
                  <p>
                    Provincia:
                    <?php echo $provincia?>
                  </p>
                  <?php } ?>
                  <?php 
                  $localidad = get_post_meta(get_the_ID(),'localidad',true);
                  if($provincia){ ?>
                  <p>
                    Localidad:
                    <?php echo $localidad?>
                  </p>
                  <?php } ?>
                  <?php 
                  $direccion = get_post_meta(get_the_ID(),'direccion',true);
                  if($direccion){ ?>
                  <p>
                    Dirección:
                    <?php echo $direccion?>
                  </p>
                  <?php } ?>
                  <?php 
                  $telefono = get_post_meta(get_the_ID(),'telefono',true);
                  if($telefono){ ?>
                  <p>
                    Teléfono:
                    <?php echo $telefono?>
                  </p>
                  <?php } ?>
                  <?php 
                  $email = get_post_meta(get_the_ID(),'email',true);
                  if($email){ ?>
                  <p>
                    Correo electrónico:
                    <?php echo $email?>
                  </p>
                  <?php } ?>
                  <?php 
                  $web = get_post_meta(get_the_ID(),'web',true);
                  if($web){ ?>
                  <p>
                    Sitio web:
                    <?php echo $web?>
                  </p>
                  <?php } ?>
                  <?php 
                  $map = get_post_meta(get_the_ID(),'mapa',true);
                  if($map){ ?>
                  <p>
                    <div id="map"></div>
                    <script>
                        function initMap() {
                          <?php
                            $data = vcsc_get_map_data(get_the_ID());
                            echo "initGmapsSingle(".$data['lat'].",".$data['lng'].",'".$data['title']."','');";
                            ?>
                        }
                    </script>
   
                  </p>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="sh-section vote-button-section fw-main-row sh-section-visibility-everywhere">
    <div class="sh-section-container container">
      <div class="fw-row">
        <div class="sh-column fw-col-xs-12">
          <div class="sh-column-wrapper">
            <div
              class="sh-button-container sh-button-style-1 vote-button-container"
            >
              <div class="sh-element-margin">
                <?php if(vcsc_contest_is_open()) {?>
                <a
                  href="#"
                  target="_self"
                  data-contest="<?php echo get_gec_contest_id(get_the_ID())?>"
                  data-candidate="<?php echo get_post_meta(get_the_ID(), 'id_gce', true)?>"
                  class="vote-button sh-button sh-button-medium loading"
                >
                  <span class="sh-button-text vote-button-text"></span>
                </a>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <?php
			endwhile;
		?>

    <?php echo get_template_part("template-parts/salsa","chiles-footer");?>


  <?php /* Clear unclosed floats */ ?>
  <div class="sh-clear"></div>
</div>


    <script
      src="https://maps.googleapis.com/maps/api/js?key=<?php echo vcsc_acf_google_map_api(array())['key'] ?>&callback=initMap&v=weekly"
      defer
    ></script>

<?php get_footer(); ?>
