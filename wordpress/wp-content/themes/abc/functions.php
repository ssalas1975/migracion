<?php

define('THEME_ABCTO_LOGS_PATH', "/NFS/media/ms/abc/tarjetaorolog/");

//define( 'THEME_ABCTO_LOGS_PATH', $_SERVER['DOCUMENT_ROOT']."/wp-content/themes/abc/" );

register_nav_menus(array(
  'primary' => __('Principal', 'abc'),
  'secondary' => __('Secundario', 'abc'),
));


function wpse_59032_remove_acf_menu()
{
  if (!current_user_can('delete_plugins')) {
    remove_menu_page('edit.php?post_type=acf');
  }
}

function wpse_59032_block_acf_screens()
{
  global $current_screen;

  if ('edit-acf' != $current_screen->id && 'custom-fields_page_acf-settings' != $current_screen->id) {
    return;
  }

  if (!current_user_can('delete_plugins')) {
    wp_die('message');
  }
}
function get_footer_custom()
{
  $card = get_field('imagen_principal', 'option');
  $titular = get_field('titular', 'option');
  $desc = get_field('descripcion', 'option');
  $anchor = get_field('boton_texto', 'option');
  $enlace = get_field('boton_enlace', 'option');

  $result .= '<div class="cardContainer"><img src="' . $card . '" class="card"><h2>' . $titular . '</h2><p>' . $desc . '</p></div>';
  $result .= '<div class="cardContainerButton"><a href="' . $enlace . '">' . $anchor . '</a></div>';

  if (get_field('lista_de_iconos', 'option')) {
    $i = 0;
    $result .= '<div class="cardContainerBoth">';
    while (has_sub_field('lista_de_iconos', 'option')) {
      $img       =  get_sub_field('icono');
      $titular       =  get_sub_field('titular');
      $descripcion       =  get_sub_field('descripcion');
      $anchor = get_sub_field('boton_texto');
      $enlace = get_sub_field('boton_enlace');

      if ($i == 0) {
        $result .= '<div class="cardContainerIconosLeft"><img src="' . $img . '"><h3>' . $titular . '</h3><p>' . $descripcion . '</p><a href="' . $enlace . '">' . $anchor . '</a></div>';
      } else {
        $result .= '<div class="cardContainerIconosRight"><img src="' . $img . '"><h3>' . $titular . '</h3><p>' . $descripcion . '</p><a href="' . $enlace . '">' . $anchor . '</a></div>';
      }
    }

    $result .= '</div>';
  }


  return $result;
}


function get_footer_copy()
{
  $logo = get_field('logo_footer', 'option');
  $contenido_izquierdo = get_field('contenido_izquierdo', 'option');
  $contenido_derecho = get_field('contenido_derecho', 'option');
  $copyright = get_field('copyright', 'option');

  $result .= '<div class="copyContainer">';
  $result .= '<div class="copyContainerLogo"><img src="' . $logo . '"></div>';
  $result .= '<div class="copyContainerleft">' . $contenido_izquierdo . '</div>';
  $result .= '<div class="copyContainerRight">' . $contenido_derecho . '</div></div>';


  $result .= '<div class="copyContainerBottom">';
  $result .= '<div class="copyContainerCopyright">' . $copyright . '</div>';
  $result .= '<div class="copyContainerEnlaces">';



  if (get_field('enlace_footer', 'option')) {
    $i = 0;
    while (has_sub_field('enlace_footer', 'option')) {
      $target = '_self';
      $titulo       =  get_sub_field('titulo');
      $enlace       =  get_sub_field('enlace');
      $target       =  get_sub_field('target');

      if ($enlace == "http://www.vocento.com/politica-cookies/") {
        $result .= '<a href="javascript:void(0);" onclick="Voonto.cmp.show();">' . $titulo . '</a>';
      }
      $result .= '<a href="' . $enlace . '" target="' . $target . '">' . $titulo . '</a>';
    }
  }

  $result .= '</div>';
  return $result;
}



function get_about_copy($id)
{
  $result = "";
  $imagen_principal = get_field('imagen_principal', $id);

  $titular = get_field('titular', $id);
  $descripcion = get_field('descripcion', $id);

  $result .= '<div class="queEsContainer">';
  $result .= '<img src="' . $imagen_principal . '">';
  $result .= '<h1>' . $titular . '</h1>';
  $result .= '<p>' . $descripcion . '</p></div>';


  $result .= '<div class="queEsContainerIconos">';

  if (get_field('lista_de_iconos', $id)) {
    $i = 0;
    while (has_sub_field('lista_de_iconos', $id)) {
      $imagen       =  get_sub_field('imagen');
      $titulo       =  get_sub_field('titulo');
      $descripcion       =  get_sub_field('descripcion');

      $result .= '<div class="item"><img src="' . $imagen . '"><h3>' . $titulo . '</h3><p>' . $descripcion . '</p></div>';
    }
  }

  $result .= '</div>';
  $boton_texto = get_field('boton_texto', $id);
  $boton_enlace = get_field('boton_enlace', $id);

  $result .= '<div class="queEsContainerButton"><a href="' . $boton_enlace . '">' . $boton_texto . '</a></div>';


  return $result;
}


function get_about_copy_seccion2($id)
{
  $result = "";

  $titular = get_field('titular_porque', $id);

  $result .= '<div class="queEsContainerPorque">';
  $result .= '<h2>' . $titular . '</h2>';
  $result .= '</div>';


  $result .= '<div class="queEsContainerIconosPorque">';

  if (get_field('lista_de_iconos_porque', $id)) {
    $i = 0;
    while (has_sub_field('lista_de_iconos_porque', $id)) {
      $i++;
      $descripcion       =  get_sub_field('descripcion');

      $result .= '<div class="item"><span>' . $i . '</span><p>' . $descripcion . '</p></div>';
    }
  }

  $result .= '</div>';
  $bajada_texto = get_field('bajada_texto', $id);

  $result .= '<div class="queEsContainerPorqueBajada">' . $bajada_texto . '</div>';


  return $result;
}


function get_about_copy_seccion3($id)
{
  $result = "";

  $titular = get_field('titular_beneficios', $id);
  $codigo_slider = get_field('codigo_slider', $id);


  $result .= '<div class="queEsContainerBeneficios">';
  $result .= '<h2>' . $titular . '</h2>';
  $result .= '</div>';


  $result .= '<div class="queEsContainerIconosBeneficios">';

  if (get_field('lista_de_iconos_beneficios', $id)) {
    while (has_sub_field('lista_de_iconos_beneficios', $id)) {
      $icono       =  get_sub_field('icono');
      $titular       =  get_sub_field('titular');
      $descripcion       =  get_sub_field('descripcion');
      $boton_texto       =  get_sub_field('boton_texto');

      $boton_enlace       =  get_sub_field('boton_enlace');

      $result .= '<div class="item"><img src="' . $icono . '"><h3>' . $titular . '</h3><p>' . $descripcion . '</p><a href="' . $boton_enlace . '">' . $boton_texto . '</a></div>';
    }
  }

  $result .= '</div>';


  $result .= '<div id="slider">' . $codigo_slider . '</div>';



  return $result;
}


remove_action('load-update-core.php', 'wp_update_plugins');
add_filter('pre_site_transient_update_plugins', '__return_null');


function remove_core_updates()
{
  global $wp_version;
  return (object) array('last_checked' => time(), 'version_checked' => $wp_version,);
}
add_filter('pre_site_transient_update_core', 'remove_core_updates');
add_filter('pre_site_transient_update_plugins', 'remove_core_updates');
add_filter('pre_site_transient_update_themes', 'remove_core_updates');

function get_beneficios_copy($id)
{
  $result = "";

  $titular = get_field('titular', $id);
  $descripcion = get_field('contenido', $id);
  $titular2 = get_field('titular_2', $id);

  $result .= '<div class="beneficiosContainer">';
  $result .= '<h1>' . $titular . '</h1>';
  $result .= '<div>' . $descripcion . '</div>';
  $result .= '<p class="destacada">' . $titular2 . '</p></div>';


  $result .= '<div class="beneficiosContainerIconos">';

  if (get_field('listado_de_iconos', $id)) {
    $i = 0;
    while (has_sub_field('listado_de_iconos', $id)) {
      $imagen       =  get_sub_field('icono');
      $titulo       =  get_sub_field('titulo');
      $boton_texto  =  get_sub_field('boton_texto', $id);
      $boton_enlace =  get_sub_field('boton_enlace', $id);

      $result .= '<div class="item"><img src="' . $imagen . '"><h3>' . $titulo . '</h3><a href="' . $boton_enlace . '">' . $boton_texto . '</a></div>';
    }
  }

  $result .= '</div>';




  return $result;
}
function xisrtl()
{
  $x = is_rtl() ? 'left' : 'right';
  echo "
  <style type='text/css'>
  .nf-admin-notice,#pageparentdiv,#advanced-custom-fields-pro,#advanced-custom-fields-options-page-adder, #ninja_forms_selector, #toplevel_page_edit-post_type-acf-field-group,#menu-posts-acf-options-page, #advanced-custom-fields-pro-update,tr[data-slug='advanced-custom-fields-options-page-adder'],tr[data-slug='advanced-custom-fields-pro'],tr[data-slug='advanced-custom-fields-pro-update'] {
  display: none !important;}
  </style>";
}
add_action('admin_footer', 'xisrtl');


function get_preguntas_copy($id)
{
  $result = "";

  $titular = get_field('titular', $id);

  $result .= '<div class="preguntasContainer">';
  $result .= '<h1>' . $titular . '</h1></div>';

  $result .= '

<div class="accordion">';

  if (get_field('preguntas_y_respuestas', $id)) {
    $i = 0;
    while (has_sub_field('preguntas_y_respuestas', $id)) {
      $i++;
      $pregunta       =  get_sub_field('pregunta');
      $respuesta      =  get_sub_field('respuesta');

      $result .= '<div class="accordion-section">
        <a class="accordion-section-title" href="#accordion-' . $i . '">' . $pregunta . '<span class="flecha accordion-section-title" href="#accordion-' . $i . '"></span></a>

        <div id="accordion-' . $i . '" class="accordion-section-content">
            ' . $respuesta . ' </div>

    </div>';
    }
  }


  $result .= '
</div>
';


  return $result;
}



function get_forms_copy($id)
{
  $result = "";

  $titular = get_field('titular', $id);
  $contenido = get_field('contenido', $id);

  if ($titular == 'Activa tu ABC ORO') {
    $titular = 'TU TARJETA ABC ORO YA ESTÁ ACTIVADA';
  }

  $result .= '<div class="contactoContainer">';
  $result .= '<h1 class="titularactivo">' . $titular . '</h1></div>';
  $result .= '<div class="contactoContainerForm">' . $contenido;
  $result .= '</div>';
  return $result;
}


function custom_login()
{
  $uploads = wp_upload_dir();
  $dir =  wp_basename($uploads['baseurl']); ?>
  <script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      $("div#login h1,p#backtoblog").remove();
      $("div#login").prepend('<img src="<?= $dir ?>/2016/09/logo.png" style="max-width:270px">');

    });
  </script>

  <style>
    body.login {
      background-image: none !important;
      background-size: cover;
      background-position: center center;
      background-color: #fff !important
    }

    #login {
      margin: auto;
      padding: 5% 0 0;
      text-align: center;
    }

    .login #nav a,
    .login #backtoblog a {
      font-size: 14px !important;
    }

    .wp-core-ui .button-primary {
      background-color: #000 !important;
      border: 1px solid #000;
    }
  </style>
<?php
}
add_action('login_enqueue_scripts', 'custom_login');



function get_menu_beneficios($id)
{
  $activeP = "";
  $activeM = "";
  $activeD = "";
  $activeA = "";

  $promo = get_field('texto_menu', 248);
  $desc = get_field('texto_menu', 280);
  $sorteo = get_field('texto_menu', 285);
  $momentos = get_field('texto_menu', 289);

  $promo_a = get_permalink(248);
  $desc_a = get_permalink(280);
  $sorteo_a = get_permalink(285);
  $momentos_a = get_permalink(289);

  switch ($id) {
    case '248':
      $activeP = ' active';
      break;

    case '280':
      $activeD = ' active';
      break;

    case '285':
      $activeA = ' active';
      break;

    case '289':
      $activeM = ' active';
      break;

    default:
      $activeP = ' active';
      break;
  }


  $result .= '<div class="menuBeneficios">
<ul id="menuB" class="menu">
<li id="promocionesEspeciales" class="promocionesE' . $activeP . '"><a href="' . $promo_a . '">' . $promo . '</a></li>
<li id="descuentosEspciales" class="descuentosE' . $activeD . '"><a href="' . $desc_a . '">' . $desc . '</a></li>
<li id="sorteosABC" class="sorteosA' . $activeA . '"><a href="' . $sorteo_a . '">' . $sorteo . '</a></li>
<li id="momentosABC" class="momentosA' . $activeM . '"><a href="' . $momentos_a . '">' . $momentos . '</a></li>
</ul></div>';

  return $result;
}

function get_puntos_de_venta($id)
{
  $result = '';
  /*'<script type="text/javascript" charset="utf-8">
      $(document).ready(function(){
            //validacion formulario
            $("#formData").validate({
          rules: {
            valor: {
                      required: true,
                      maxlength: function(element){
                if( $("#tipo").val() == 0)
                    return 5;
                else
                  return 125;
                },
              minlength: function(element){
                          if( $("#tipo").val() == 0 )
                                return 5;
                else
                  return 1;
              }
            }
          },
          submitHandler: function(form) {
                var pTipo=$("#tipo").val();
                var pValor=$("#valor").val();

                if( pTipo == \'0\' ){
              // Carga el iFrame (código postal)
              $(\'#listado\').html(\'<iframe  scrolling="no"
              src="https://servicios.gpress.renr.es/manager/localizadorapiv3/mapabonos.
              jsp?cp=\'+$(\'#valor\').val()+\'&mostrar=all&h=500&w=500" width="520"
              height="520">\');
            } else {
              // Carga el iFrame (dirección)
              $(\'#listado\').html(\'<iframe  scrolling="no"
              src="https://servicios.gpress.renr.es/manager/localizadorapiv3/mapabonos.
              jsp?dir=\'+$(\'#valor\').val()+\'&mostrar=all&h=500&w=500" width="520"
              height="520">\');
            }
          }
        });
      });

      function modificarPlaceHolder(tipoBusqueda){
        if (tipoBusqueda == 0)
                $("#valor").attr("placeholder", "Teclee cód. postal...");
        else if(tipoBusqueda == 1)
                $("#valor").attr("placeholder", "Teclee dirección...");
      }
    </script>
    <div id="formulario">
        <!-- Inicio del formulario -->
      <form id="formData">

        <div>
          <label for="tipo">Tipo de búsqueda</label>
          <select name="tipo" id="tipo" onchange="modificarPlaceHolder(this.value)">
                    <option value="0">Cód. postal</option>
            <option value="1">Dirección</option>
                </select>
          <label for="valor" >Valor</label>
                  <input type="text" name="valor" id="valor" placeholder="Teclee cód.postal..."  size="45" >
                  <input type="submit" id="boton" class="boton">
            </div>
        </form>
    </div>
    <!-- div en el que se cargará el iframe con el mapa -->
    <div id="listado"></div>';

    return $result;*/
}

function get_promociones_exclusivas($id)
{
  $result = "";

  $titular = get_field('titular_texto', $id);
  $imagen_principal = get_field('imagen_principal', $id);




  $result .= '<div class="promocionesExclusivasContainer">';
  $result .= '<img src="' . $imagen_principal . '"><h1>' . $titular . '</h1></div>';

  $result .= '

<div class="accordion">';

  if (get_field('promociones', $id)) {
    $i = 0;
    while (has_sub_field('promociones', $id)) {
      $i++;
      $imagen       =  get_sub_field('imagen_de_promocion');
      $titular       =  get_sub_field('titular_de_promocion');
      $contenido       =  get_sub_field('contenido');
      $relacion       =  get_sub_field('relacion');

      $tipo_de_contenido       =  get_sub_field('tipo_de_contenido');
      $estado_de_promocion       =  get_sub_field('estado_de_promocion');


      $agregar_sorteo = get_sub_field('agregar_sorteo');
      $shorcode_sorteo = get_sub_field('shorcode_sorteo');


      if (strtolower($estado_de_promocion) == 'actual') {
        $flecha = '<span class="flecha accordion-section-title" href="#accordion-' . $i . '"></span>';
        $hidecss = "";
      } else {
        $flecha = '';
        $hidecss = " hide";
      }

      if ($imagen != "") {
        $cimagen = '<img src="' . $imagen . '">';
      }


      $result .= '<div class="accordion-section ' . strtolower($estado_de_promocion) . '">
        <a class="accordion-section-title" href="#accordion-' . $i . '"><div class="fondo-img">' . $cimagen . '</div> <br> ' . $titular . $flecha . '<div class="' . strtolower($estado_de_promocion) . '"></div></a>

        <div id="accordion-' . $i . '" class="accordion-section-content' . $hidecss . '">
            ' . $contenido;

      if ($tipo_de_contenido == 'Si') {
        $categoriaID = $relacion;


        $args = array('posts_per_page' => -1, 'category' => $categoriaID);
        $catPost = get_posts($args);

        $x = 0;
        foreach ($catPost as $post) : setup_postdata($post);
          $x++;
          $titular = get_field('titular', $post->ID);
          $contenido = get_field('contenido', $post->ID);
          $pie_contenido = get_field('pie_contenido', $post->ID);

          $result .= '<div class="containerEspecial">';

          if (get_field('slider', $post->ID)) {
            $slider = '<div id="carousel' . $x . '" class="carousel slide" data-ride="carousel">';


            $z = 0;
            $ols = "";
            $slides = "";
            while (has_sub_field('slider', $post->ID)) {
              $imagen       =  get_sub_field('imagen');

              if ($z == 0) {
                $active = ' active';
              } else {
                $active = '';
              }

              $slides .= ' <div class="item' . $active . '">
      <img src="' . $imagen . '">

    </div>';

              $ols .= '<li data-target="#carousel' . $x . '" data-slide-to="' . $z . '" class="' . $active . '"></li>';

              $z++;
            }

            $slider .= '<ol class="carousel-indicators">' . $ols . '</ol>';
            $slider .= '<div class="carousel-inner" role="listbox">' . $slides . '</div>';
            $slider .= '</div>';
          }





          $result .= $slider . '<div class="listItemH2"><h2>' . $titular . '</h2></div><div class="listItemContenido">' . $contenido;
          $result .= '</div><div class="listItemPie">' . $pie_contenido . '</div></div>';


        endforeach;
        wp_reset_postdata();
      }


      if ($agregar_sorteo == "Si") {
        $result .= do_shortcode($shorcode_sorteo);
        $result .= " fue si";
      }

      $result .= '</div>

    </div>';
    }
  }


  $result .= '
</div>
';


  return $result;
}

add_filter('wpcf7_support_html5_fallback', '__return_true');



add_filter('wpcf7_validate_text*', 'cf7_custom_form_validation_onlychar', 10, 2); // Req. text field


function cf7_custom_form_validation_onlychar($result, $tag)
{
  $tag = new WPCF7_Shortcode($tag);

  if ('Nombre' == $tag->name) {
    $your_field = isset($_POST['Nombre']) ? trim($_POST['Nombre']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }

  if ('Apellido1' == $tag->name) {
    $your_field = isset($_POST['Apellido1']) ? trim($_POST['Apellido1']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }

  if ('Apellido2' == $tag->name) {
    $your_field = isset($_POST['Apellido2']) ? trim($_POST['Apellido2']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }

  if ('Nombredelavia' == $tag->name) {
    $your_field = isset($_POST['Nombredelavia']) ? trim($_POST['Nombredelavia']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }


  if ('Localidad' == $tag->name) {
    $your_field = isset($_POST['Localidad']) ? trim($_POST['Localidad']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }


  if ('Provincia' == $tag->name) {
    $your_field = isset($_POST['Provincia']) ? trim($_POST['Provincia']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }


  if ('Apellidos' == $tag->name) {
    $your_field = isset($_POST['Apellidos']) ? trim($_POST['Apellidos']) : '';
    if (!preg_match('/^[\p{Latin}\s]+$/u', $your_field)) {
      $result->invalidate($tag, "No se deben indicar caracteres numéricos.");
    }
  }

  if ('Movil' == $tag->name) {
    $your_field = isset($_POST['Movil']) ? trim($_POST['Movil']) : '';
    if (!ctype_digit($your_field)) {
      $result->invalidate($tag, "Solo se deben indicar caracteres numéricos");
    }
  }

  if ('Numero' == $tag->name) {
    $your_field = isset($_POST['Numero']) ? trim($_POST['Numero']) : '';
    if (!ctype_digit($your_field)) {
      $result->invalidate($tag, "Solo se deben indicar caracteres numéricos");
    }
  }


  if ('CodigoP' == $tag->name) {
    $your_field = isset($_POST['CodigoP']) ? trim($_POST['CodigoP']) : '';
    if (!ctype_digit($your_field)) {
      $result->invalidate($tag, "Solo se deben indicar caracteres numéricos");
    }
  }


  if ('CodigoP' == $tag->name) {
    $your_field = isset($_POST['CodigoP']) ? trim($_POST['CodigoP']) : '';
    if ((!preg_match('/^[0-9]{5}$/', $your_field))) {
      $result->invalidate($tag, "Solo se permite un zipcode de 5 digitos.");
    }
  }



  if ('numerotarjeta' == $tag->name) {
    $your_field = isset($_POST['numerotarjeta']) ? trim($_POST['numerotarjeta']) : '';
    // if (!ctype_digit($your_field)) {
    //       $result->invalidate( $tag, "Solo se deben indicar caracteres numéricos." );
    //     }
    // $re = '/^[0-9]{4}[ ][0-9]{4}[ ][0-9]{4}[ ][0-9]{4}$/m';
    $re = '/^[0-9]{4}[0-9]{4}[0-9]{4}[0-9]{4}$/m';
    // $str = '1234 1234 1234 1234';
    $str = $your_field;
    preg_match_all($re, $str, $matches, PREG_SET_ORDER, 0);

    if (empty($matches)) {
      $result->invalidate($tag, "El número de tarjeta no es válido");
    }
  }

  if ('Telefono' == $tag->name) {
    $your_field = isset($_POST['Telefono']) ? trim($_POST['Telefono']) : '';
    if (!ctype_digit($your_field)) {
      $result->invalidate($tag, "Solo se deben indicar caracteres numéricos");
    }
  }




  return $result;
}


function calendar_js()
{
?>
  <script>
    jQuery(function($) {
      $(".fechanacimiento").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'dd/mm/yy',
        minDate: '-100Y',
        yearRange: "-100:+0",
        currentText: 'Hoy',
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
        dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Juv', 'Vie', 'Sáb'],
        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
        maxDate: new Date()

      });

    });
  </script>
<?php
}
add_action('wp_footer', 'calendar_js');

function reconvertir_frecuentas($data)
{
  $frecuencia = array();
  $valores = "";
  foreach ($data as $valor) {
    if ($valor == "Todos los días") {
      continue;
    }

    $data = convertir_frecuencias($valor);
    $pos = strpos($data, '1');
    $frecuencia[$pos] = '1';
  }

  if (empty($frecuencia)) {
    $valores = '111111100';
  } else {
    for ($i = 0; $i <= 8; $i++) {
      if (!array_key_exists($i, $frecuencia)) {
        $frecuencia[$i] = '0';
      }
    }
    ksort($frecuencia);
    $valores = str_replace(",", "", implode(",", $frecuencia));
  }

  return $valores;
}

function convertir_frecuencias($valor)
{
  switch ($valor) {
    case 'Frecuencia':
      $value = '000000000';
      break;
    case 'Todos los días':
      $value = '111111100';
      break;
    case 'Lunes':
      $value = '100000000';
      break;
    case 'Martes':
      $value = '010000000';
      break;
    case 'Miércoles':
      $value = '001000000';
      break;
    case 'Jueves':
      $value = '000100000';
      break;
    case 'Viernes':
      $value = '000010000';
      break;
    case 'Sábado':
      $value = '000001000';
      break;
    case 'Domingo':
      $value = '000000100';
      break;
    case 'Sólo cuando me interesa una noticia':
      $value = '000000010';
      break;
    case 'Sólo cuando me interesa una promoción':
      $value = '000000001';
      break;
    default:
      $value = '000000000';
      break;
  }

  return $value;
}




function alta_activacion($posted_data)
{
  $numerotarjeta = $posted_data['numerotarjeta'];
  $nombre_ = $posted_data['Nombre'];
  $apellido1_ = $posted_data['Apellido1'];
  $apellido2 = $posted_data['Apellido2'];
  $movil_ = $posted_data['Movil'];
  $email_ = $posted_data['CorreoElectronico'];
  $nacimiento_ = $posted_data['fechadenacimiento'];
  $genero_ = $posted_data['Genero'];

  if ($genero_ == 'Masculino') {
    $gener_val = 'M';
  } else {
    $gener_val = 'F';
  }

  $novedades = $posted_data['DeseoRecibirNovedades'][0]; //if is "" unchecked
  if ($novedades != "") {
    $chek_novedad = '1';
  } else {
    $chek_novedad = '0';
  }
  $noticias = $posted_data['DeseoRecibirNoticiasABC'][0];

  if ($noticias != "") {
    $chek_noticia = '1';
  } else {
    $chek_noticia = '0';
  }

  $tipodeVia = $posted_data['TipodeVia'];
  $nombredelavia = $posted_data['Nombredelavia'];
  $localidad = $posted_data['Localidad'];
  $provincia = $posted_data['Provincia'];
  $numero = $posted_data['Numero'];
  $bloque = $posted_data['Bloque'];
  $nPiso = $posted_data['NPiso'];
  $letra = $posted_data['Letra'];
  $codigoP = $posted_data['CodigoP'];
  $miembros = $posted_data['miembros'];


  $origen = '3';

  $fechas = explode("/", $nacimiento_);

  $dia_ = $fechas[0];
  $mes_ = $fechas[1];
  $anio_ = $fechas[2];
  $query = "origen=" . $origen . "&pNumeroTarjeta=" . $numerotarjeta . "&pNombre=" . $nombre_ . "&pApellido1=" . $apellido1_ . "&pApellido2=" . $apellido2 . "&pTelefonoMovil=" . $movil_ . "&pCodigoPostal=" . $codigoP . "&pVia=" . $tipodeVia . "&pNombreCalle=" . $nombredelavia . "&pNumero=" . $numero . "&pBloque=" . $bloque . "&pPiso=" . $nPiso . "&pLetra=" . $letra . "&pProvincia=" . $provincia . "&pPoblacion=" . $localidad . "&pComunicacionComercial=" . $chek_noticia . "&pComunicacionComercialExternos=" . $chek_novedad . "&pEmail=" . $email_ . "&pGenero=" . $gener_val . "&pFechaNacimientoAAAA=" . $anio_ . "&pFechaNacimientoMM=" . $mes_ . "&pFechaNacimientoDD=" . $dia_ . "&pMiembrosHogar=" . $miembros;
  $url_log = THEME_ABCTO_LOGS_PATH;
  $line = "\n" . " #" . date('Y-m-d H:i:s') . " - " . $_SERVER["REMOTE_ADDR"] . "\n";
  error_log($line . " - QUERY: " . $query . "\n", 3, $url_log . "log.txt");



  $url = 'http://abc-oro.renr.es/almacenarAltaExterna.jsp';
  $ch = curl_init();

  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "origen=" . $origen . "&pNumeroTarjeta=" . $numerotarjeta . "&pNombre=" . $nombre_ . "&pApellido1=" . $apellido1_ . "&pApellido2=" . $apellido2 . "&pTelefonoMovil=" . $movil_ . "&pCodigoPostal=" . $codigoP . "&pVia=" . $tipodeVia . "&pNombreCalle=" . $nombredelavia . "&pNumero=" . $numero . "&pBloque=" . $bloque . "&pPiso=" . $nPiso . "&pLetra=" . $letra . "&pProvincia=" . $provincia . "&pPoblacion=" . $localidad . "&pComunicacionComercial=" . $chek_noticia . "&pComunicacionComercialExternos=" . $chek_novedad . "&pEmail=" . $email_ . "&pGenero=" . $gener_val . "&pFechaNacimientoAAAA=" . $anio_ . "&pFechaNacimientoMM=" . $mes_ . "&pFechaNacimientoDD=" . $dia_ . "&pMiembrosHogar=" . $miembros);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $server_output = curl_exec($ch);
  curl_close($ch);

  return $server_output;
}





function alta_solicitud($posted_data)
{
  $nombre_ = $posted_data['Nombre'];
  $apellido1_ = $posted_data['Apellido1'];
  $apellido2 = $posted_data['Apellido2'];
  $movil_ = $posted_data['Movil'];
  $email_ = $posted_data['CorreoElectronico'];
  $nacimiento_ = $posted_data['fechadenacimiento'];
  $genero_ = $posted_data['Genero'];

  if ($genero_ == 'Masculino') {
    $gener_val = 'M';
  } else {
    $gener_val = 'F';
  }

  $novedades = $posted_data['DeseoRecibirNovedades'][0]; //if is "" unchecked
  if ($novedades != "") {
    $chek_novedad = '1';
  } else {
    $chek_novedad = '0';
  }
  $noticias = $posted_data['DeseoRecibirNoticiasABC'][0];

  if ($noticias != "") {
    $chek_noticia = '1';
  } else {
    $chek_noticia = '0';
  }

  $tipodeVia = $posted_data['TipodeVia'];
  $nombredelavia = $posted_data['Nombredelavia'];
  $localidad = $posted_data['Localidad'];
  $provincia = $posted_data['Provincia'];
  $numero = $posted_data['Numero'];
  $bloque = $posted_data['Bloque'];
  $nPiso = $posted_data['NPiso'];
  $letra = $posted_data['Letra'];
  $codigoP = $posted_data['CodigoP'];
  $miembros = $posted_data['miembros'];

  $origen = '101';

  $fechas = explode("/", $nacimiento_);

  $dia_ = $fechas[0];
  $mes_ = $fechas[1];
  $anio_ = $fechas[2];

  $query = "origen=" . $origen . "&pNombre=" . $nombre_ . "&pApellido1=" . $apellido1_ . "&pApellido2=" . $apellido2 . "&pTelefonoMovil=" . $movil_ . "&pCodigoPostal=" . $codigoP . "&pVia=" . $tipodeVia . "&pNombreCalle=" . $nombredelavia . "&pNumero=" . $numero . "&pBloque=" . $bloque . "&pPiso=" . $nPiso . "&pLetra=" . $letra . "&pProvincia=" . $provincia . "&pPoblacion=" . $localidad . "&pComunicacionComercial=" . $chek_noticia . "&pComunicacionComercialExternos=" . $chek_novedad . "&pEmail=" . $email_ . "&pGenero=" . $gener_val . "&pFechaNacimientoAAAA=" . $anio_ . "&pFechaNacimientoMM=" . $mes_ . "&pFechaNacimientoDD=" . $dia_ . "&pMiembrosHogar=" . $miembros;
  $url_log = THEME_ABCTO_LOGS_PATH;
  $line = "\n" . " #" . date('Y-m-d H:i:s') . " - " . $_SERVER["REMOTE_ADDR"] . "\n";
  error_log($line . " - QUERY: " . $query . "\n", 3, $url_log . "log.txt");

  $url = 'http://abc-oro.renr.es/almacenarAltaExterna.jsp';

  $ch = curl_init();


  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "origen=" . $origen . "&pNombre=" . $nombre_ . "&pApellido1=" . $apellido1_ . "&pApellido2=" . $apellido2 . "&pTelefonoMovil=" . $movil_ . "&pCodigoPostal=" . $codigoP . "&pVia=" . $tipodeVia . "&pNombreCalle=" . $nombredelavia . "&pNumero=" . $numero . "&pBloque=" . $bloque . "&pPiso=" . $nPiso . "&pLetra=" . $letra . "&pProvincia=" . $provincia . "&pPoblacion=" . $localidad . "&pComunicacionComercial=" . $chek_noticia . "&pComunicacionComercialExternos=" . $chek_novedad . "&pEmail=" . $email_ . "&pGenero=" . $gener_val . "&pFechaNacimientoAAAA=" . $anio_ . "&pFechaNacimientoMM=" . $mes_ . "&pFechaNacimientoDD=" . $dia_ . "&pMiembrosHogar=" . $miembros);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $server_output = curl_exec($ch);
  curl_close($ch);

  return $server_output;
}


function alta_encuesta($posted_data, $idusuario)
{

  /*$abc = $posted_data['ABC'];
     $abc_value = convertir_frecuencias($abc);*/
  if (isset($posted_data['ABC'])) {
    $abc_value = reconvertir_frecuentas($posted_data['ABC']);
  } else {
    $abc_value = '000000000';
  }


  /*$elmundo = $posted_data['ELMUNDO'];
    $elmundo_value = convertir_frecuencias($elmundo);*/
  if (isset($posted_data['ELMUNDO'])) {
    $elmundo_value = reconvertir_frecuentas($posted_data['ELMUNDO']);
  } else {
    $elmundo_value = '000000000';
  }


  /*$elpais = $posted_data['ELPAIS'];
    $elpais_value = convertir_frecuencias($elpais);*/
  if (isset($posted_data['ELPAIS'])) {
    $elpais_value = reconvertir_frecuentas($posted_data['ELPAIS']);
  } else {
    $elpais_value = '000000000';
  }

  /*$larazon = $posted_data['LARAZON'];
    $larazon_value = convertir_frecuencias($larazon);*/
  if (isset($posted_data['LARAZON'])) {
    $larazon_value = reconvertir_frecuentas($posted_data['LARAZON']);
  } else {
    $larazon_value = '000000000';
  }

  $leootro = $posted_data['leootro'][0];

  if ($leootro != "") {
    //$frecuencia= convertir_frecuencias($posted_data['FRECUENCIA']);
    $frecuencia = reconvertir_frecuentas($posted_data['FRECUENCIA']);
  } else {
    $frecuencia = '000000000';
  }

  $IndiqueCual = $posted_data['IndiqueCual'];

  $pCompraDiarioSevilla = '000000000';
  $pCompraCorreoAndalucia = '000000000';



  $query = "promoABC_idUsuario=" . $idusuario . "&pCompraABC=" . $abc_value . "&pCompraElPais=" . $elpais_value . "&pCompraElMundo=" . $elmundo_value . "&pCompraLaRazon=" . $larazon_value . "&pCompraDiarioSevilla=" . $pCompraDiarioSevilla . "&pCompraCorreoAndalucia=" . $pCompraCorreoAndalucia . "&pCompraOtro=" . $frecuencia . "&pNombreOtro=" . $IndiqueCual;

  $url_log = THEME_ABCTO_LOGS_PATH;
  $line = "\n" . " #" . date('Y-m-d H:i:s') . " - " . $_SERVER["REMOTE_ADDR"] . "\n";
  error_log($line . " - QUERY: " . $query . "\n", 3, $url_log . "log.txt");


  $url = 'http://abc-oro.renr.es/almacenarEncuestaExterna.jsp';

  $ch = curl_init();


  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_POST, 1);
  curl_setopt($ch, CURLOPT_POSTFIELDS, "promoABC_idUsuario=" . $idusuario . "&pCompraABC=" . $abc_value . "&pCompraElPais=" . $elpais_value . "&pCompraElMundo=" . $elmundo_value . "&pCompraLaRazon=" . $larazon_value . "&pCompraDiarioSevilla=" . $pCompraDiarioSevilla . "&pCompraCorreoAndalucia=" . $pCompraCorreoAndalucia . "&pCompraOtro=" . $frecuencia . "&pNombreOtro=" . $IndiqueCual);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $server_output = curl_exec($ch);
  curl_close($ch);

  return $server_output;
}


function cf7_beforesend($cf7)
{
  $submission = WPCF7_Submission::get_instance();

  if ($submission) {
    $url_log = THEME_ABCTO_LOGS_PATH;
    $posted_data = $submission->get_posted_data();

    if ($posted_data['_wpcf7'] == '173') {
      $aditional = 'on_sent_ok: "location = \'/gracias-solicitar/\';"';
      $args = array("additional_settings" => $aditional);



      $wpcf7      = WPCF7_ContactForm::get_current();

      $line = "\n" . " #" . date('Y-m-d H:i:s') . " - " . $_SERVER["REMOTE_ADDR"] . "\n";
      error_log($line . " - Peticion alta de Solicitud: " . "\n", 3, $url_log . "log.txt");

      $respuesta_alta      = alta_solicitud($posted_data);
      $handAlta = explode('||', $respuesta_alta);
      if ($handAlta[0] == 'ERROR') {
        error_log($line . " - Respuesta desde servidor alta solicitud Error: " . $handAlta[1] . "\n", 3, $url_log . "log.txt");
        $aditional = 'on_sent_ok: "location = \'/tarjeta-ko/\';"';
        $mail2         = $wpcf7->prop('mail_2');
        $mail2['recipient'] = '';
        $mail2['additional_headers'] = '';
        $args = array(
          "mail_2" => $mail2, "additional_settings" => $aditional
        );
      }
      if ($handAlta[0] == 'OK') {
        error_log($line . " - Respuesta desde servidor alta solicitud Ok: " . $handAlta[1] . "\n", 3, $url_log . "log.txt");

        $respuesta_encuesta      = alta_encuesta($posted_data, $handAlta[1]);

        $handEncuesta = explode('||', $respuesta_encuesta);

        if ($handEncuesta[0] == 'ERROR') {
          error_log($line . " - Respuesta desde servidor encuesta Error: " . $handEncuesta[1] . "\n", 3, $url_log . "log.txt");
        } //end error encuesta


        if ($handEncuesta[0] == 'OK') {
          error_log($line . " - Respuesta alta encuesta exitosa." . "\n", 3, $url_log . "log.txt");
        } //end alta exitosa encuesta y solicitud
      } // end alta ok

      $wpcf7->set_properties($args);
    } //end post data solicitud tarjeta





    if ($posted_data['_wpcf7'] == '187') {
      $aditional = 'on_sent_ok: "location = \'/gracias-activar/\';"';
      $wpcf7      = WPCF7_ContactForm::get_current();
      $args = array(
        "mail_2" => $mail2, "additional_settings" => $aditional
      );


      $line = "\n" . " #" . date('Y-m-d H:i:s') . " - " . $_SERVER["REMOTE_ADDR"] . "\n";
      $respuesta_alta      = alta_activacion($posted_data);
      error_log($line . "- Peticion alta de Activacion: " . "\n", 3, $url_log . "log.txt");

      $handAlta = explode('||', $respuesta_alta);
      if ($handAlta[0] == 'ERROR') {
        error_log($line . "- Respuesta desde servidor activacion Error: " . $handAlta[1] . "\n", 3, $url_log . "log.txt");

        $aditional = 'on_sent_ok: "location = \'/tarjeta-ko/\';"';
        $mail2         = $wpcf7->prop('mail_2');
        $mail2['recipient'] = '';
        $mail2['additional_headers'] = '';
        $args = array(
          "mail_2" => $mail2, "additional_settings" => $aditional
        );
      }

      if ($handAlta[0] == 'OK') {
        error_log($line . "- Respuesta desde servidor activacion OK: " . $handAlta[1] . "\n", 3, $url_log . "log.txt");
        $respuesta_encuesta      = alta_encuesta($posted_data, $handAlta[1]);

        $handEncuesta = explode('||', $respuesta_encuesta);

        if ($handEncuesta[0] == 'ERROR') {
          error_log($line . "  - Respuesta desde servidor encuesta Error: " . $handEncuesta[1] . "\n", 3, $url_log . "log.txt");
        } //end error encuesta


        if ($handEncuesta[0] == 'OK') {
          error_log($line . " - Respuesta alta de activacion exitosa." . "\n", 3, $url_log . "log.txt");
        } //end activar exitosa encuesta y alta
      } // end activar ok


      $wpcf7->set_properties($args);
    } //end post data activar tarjeta
  } // end submission
} //end function before Send


add_action('wpcf7_before_send_mail', 'cf7_beforesend');



if (function_exists('acf_add_local_field_group')) :

  acf_add_local_field_group(array(
    'key' => 'group_57cd934307e8f',
    'title' => 'Beneficios ABC ORO',
    'fields' => array(
      array(
        'key' => 'field_57cd93410f2ee',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cd934a0f2ef',
        'label' => 'Contenido',
        'name' => 'contenido',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'basic',
        'media_upload' => 0,
      ),
      array(
        'key' => 'field_57cf9aca87b87',
        'label' => 'Titular 2',
        'name' => 'titular_2',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cd93620f2f0',
        'label' => 'Listado de íconos',
        'name' => 'listado_de_iconos',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => '',
        'max' => '',
        'layout' => 'block',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57cd937d0f2f1',
            'label' => 'Icono',
            'name' => 'icono',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '.jpg, .png , .gif',
          ),
          array(
            'key' => 'field_57cd93990f2f2',
            'label' => 'Titulo',
            'name' => 'titulo',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cd93b00f2f3',
            'label' => 'Boton - Enlace',
            'name' => 'boton_enlace',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cd93c10f2f4',
            'label' => 'Boton - Texto',
            'name' => 'boton_texto',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
        ),
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '7',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57cda1d3e9a5c',
    'title' => 'Contacto / Forms / Terminos Legales',
    'fields' => array(
      array(
        'key' => 'field_57cda1a9d7deb',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cdf9170270a',
        'label' => 'Contenido',
        'name' => 'contenido',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'full',
        'media_upload' => 0,
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '12',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '31',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '33',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '29',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '164',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '166',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '177',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '179',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '192',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '195',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '31',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '238',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '31',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '31',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '335',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '371',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '166',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '386',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '486',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '499',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '562',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '576',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '573',
        ),
      ),
      array(
        array(
          'param' => 'page_template',
          'operator' => '==',
          'value' => 'terminos.php',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'acf_after_title',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57cfaa45cda4e',
    'title' => 'Entradas / Tablas',
    'fields' => array(
      array(
        'key' => 'field_57cfaa27493d7',
        'label' => 'Slider',
        'name' => 'slider',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => '',
        'max' => '',
        'layout' => 'table',
        'button_label' => 'Agregar Imagen',
        'sub_fields' => array(
          array(
            'key' => 'field_57cfaa61493d8',
            'label' => 'Imagen',
            'name' => 'imagen',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '',
          ),
        ),
      ),
      array(
        'key' => 'field_57cfaa8a493d9',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'textarea',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'maxlength' => '',
        'rows' => '',
        'new_lines' => 'br',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cfaa9a493da',
        'label' => 'Contenido',
        'name' => 'contenido',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'basic',
        'media_upload' => 0,
      ),
      array(
        'key' => 'field_57cfaae4493db',
        'label' => 'Pie de contenido',
        'name' => 'pie_contenido',
        'type' => 'textarea',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'maxlength' => '',
        'rows' => '',
        'new_lines' => 'br',
        'readonly' => 0,
        'disabled' => 0,
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'post_type',
          'operator' => '==',
          'value' => 'post',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57c9d7e7d4f76',
    'title' => 'Pie de página comun',
    'fields' => array(
      array(
        'key' => 'field_57ca6a60ea855',
        'label' => 'FOOTER',
        'name' => '',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57c9d852c388d',
        'label' => 'Imágen principal',
        'name' => 'imagen_principal',
        'type' => 'image',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 100,
          'class' => '',
          'id' => '',
        ),
        'return_format' => 'url',
        'preview_size' => 'full',
        'library' => 'all',
        'min_width' => '',
        'min_height' => '',
        'min_size' => '',
        'max_width' => '',
        'max_height' => '',
        'max_size' => '',
        'mime_types' => '.jpg, .png, .gif',
      ),
      array(
        'key' => 'field_57ca684a0fbab',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57ca68640fbac',
        'label' => 'Descripción',
        'name' => 'descripcion',
        'type' => 'textarea',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'maxlength' => '',
        'rows' => '',
        'new_lines' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57ca68940fbad',
        'label' => 'Botón - Texto',
        'name' => 'boton_texto',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57ca68b70fbae',
        'label' => 'Botón - Enlace',
        'name' => 'boton_enlace',
        'type' => 'url',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
      ),
      array(
        'key' => 'field_57ca692a0fbaf',
        'label' => 'Lista de íconos',
        'name' => 'lista_de_iconos',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => 'field_57ca69610fbb1',
        'min' => 2,
        'max' => 2,
        'layout' => 'block',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57ca693e0fbb0',
            'label' => 'Icono',
            'name' => 'icono',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '',
          ),
          array(
            'key' => 'field_57ca69610fbb1',
            'label' => 'Titular',
            'name' => 'titular',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57ca696a0fbb2',
            'label' => 'Descripción',
            'name' => 'descripcion',
            'type' => 'textarea',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'maxlength' => '',
            'rows' => '',
            'new_lines' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57ca697f0fbb3',
            'label' => 'Botón - Texto',
            'name' => 'boton_texto',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57ca69910fbb4',
            'label' => 'Botón - Enlace',
            'name' => 'boton_enlace',
            'type' => 'url',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
          ),
        ),
      ),
      array(
        'key' => 'field_57ca6a86ea856',
        'label' => 'FOOTER SUB',
        'name' => 'footer_sub',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57cb2691b6888',
        'label' => 'Logo de pie de página',
        'name' => 'logo_footer',
        'type' => 'image',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'return_format' => 'url',
        'preview_size' => 'thumbnail',
        'library' => 'all',
        'min_width' => '',
        'min_height' => '',
        'min_size' => '',
        'max_width' => 140,
        'max_height' => 140,
        'max_size' => 2,
        'mime_types' => '.jpg, .png, .gif',
      ),
      array(
        'key' => 'field_57cb26ecb6889',
        'label' => 'Contenido izquierdo',
        'name' => 'contenido_izquierdo',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'basic',
        'media_upload' => 0,
      ),
      array(
        'key' => 'field_57cb2713b688a',
        'label' => 'Contenido derecho',
        'name' => 'contenido_derecho',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'basic',
        'media_upload' => 0,
      ),
      array(
        'key' => 'field_57cb272ab688b',
        'label' => 'Copyright',
        'name' => 'copyright',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb2738b688c',
        'label' => 'Enlaces pie de página',
        'name' => 'enlace_footer',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => '',
        'max' => '',
        'layout' => 'block',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57cb2761b688d',
            'label' => 'Titulo',
            'name' => 'titulo',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cb276bb688e',
            'label' => 'Enlace / Link',
            'name' => 'enlace',
            'type' => 'url',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
          ),
          array(
            'key' => 'field_57d6d59843cc6',
            'label' => 'Target',
            'name' => 'target',
            'type' => 'select',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'choices' => array(
              '_blank' => '_blank',
              '_self' => '_self',
              '_parent' => '_parent',
              '_top' => '_top',
            ),
            'default_value' => array(),
            'allow_null' => 0,
            'multiple' => 0,
            'ui' => 0,
            'ajax' => 0,
            'placeholder' => '',
            'disabled' => 0,
            'readonly' => 0,
          ),
        ),
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'options_page',
          'operator' => '==',
          'value' => 'abc-theme',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => '',
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57cd9a12d196a',
    'title' => 'Preguntas Frecuentes',
    'fields' => array(
      array(
        'key' => 'field_57cd99f9a03dc',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cd9a0da03dd',
        'label' => 'Preguntas y respuestas',
        'name' => 'preguntas_y_respuestas',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => '',
        'max' => '',
        'layout' => 'block',
        'button_label' => 'Agregar otra pregunta',
        'sub_fields' => array(
          array(
            'key' => 'field_57cd9a1fa03de',
            'label' => 'Pregunta',
            'name' => 'pregunta',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cd9a32a03df',
            'label' => 'Respuesta',
            'name' => 'respuesta',
            'type' => 'wysiwyg',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'tabs' => 'all',
            'toolbar' => 'basic',
            'media_upload' => 0,
          ),
        ),
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '10',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57cfa2fcd944d',
    'title' => 'Promociones Exclusivas / Descuentos Especiales / Sorteos / Momentos',
    'fields' => array(
      array(
        'key' => 'field_57cfa2f036f81',
        'label' => 'Texto - Menú',
        'name' => 'texto_menu',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cfa5e630e10',
        'label' => 'Texto - Titular',
        'name' => 'titular_texto',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cfa5f430e11',
        'label' => 'Imagen Principal',
        'name' => 'imagen_principal',
        'type' => 'image',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'return_format' => 'url',
        'preview_size' => 'thumbnail',
        'library' => 'all',
        'min_width' => '',
        'min_height' => '',
        'min_size' => '',
        'max_width' => '',
        'max_height' => '',
        'max_size' => '',
        'mime_types' => '',
      ),
      array(
        'key' => 'field_57cfa61330e12',
        'label' => 'Promociones',
        'name' => 'promociones',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => '',
        'max' => '',
        'layout' => 'block',
        'button_label' => 'Agregar Otra',
        'sub_fields' => array(
          array(
            'key' => 'field_57cfa63330e13',
            'label' => 'Imagen de promocion',
            'name' => 'imagen_de_promocion',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '',
          ),
          array(
            'key' => 'field_57cfa66a30e14',
            'label' => 'Titular de promoción',
            'name' => 'titular_de_promocion',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cfa6a430e16',
            'label' => 'Contenido',
            'name' => 'contenido',
            'type' => 'wysiwyg',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'tabs' => 'all',
            'toolbar' => 'full',
            'media_upload' => 0,
          ),
          array(
            'key' => 'field_57cfa67830e15',
            'label' => 'Agregar relación / tabla',
            'name' => 'tipo_de_contenido',
            'type' => 'radio',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'choices' => array(
              'No' => 'No',
              'Si' => 'Si',
            ),
            'other_choice' => 0,
            'save_other_choice' => 0,
            'default_value' => '',
            'layout' => 'horizontal',
          ),
          array(
            'key' => 'field_57cfa6b930e17',
            'label' => 'Relación con tabla (entrada)',
            'name' => 'relacion',
            'type' => 'taxonomy',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => array(
              array(
                array(
                  'field' => 'field_57cfa67830e15',
                  'operator' => '==',
                  'value' => 'Si',
                ),
              ),
            ),
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'taxonomy' => 'category',
            'field_type' => 'select',
            'allow_null' => 0,
            'add_term' => 0,
            'save_terms' => 0,
            'load_terms' => 0,
            'return_format' => 'id',
            'multiple' => 0,
          ),
          array(
            'key' => 'field_57d075f45eb3d',
            'label' => '¿Desea agregar el formulario de sorteo?',
            'name' => 'agregar_sorteo',
            'type' => 'radio',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'choices' => array(
              'Si' => 'Si',
              'No' => 'No',
            ),
            'other_choice' => 0,
            'save_other_choice' => 0,
            'default_value' => 'No',
            'layout' => 'vertical',
          ),
          array(
            'key' => 'field_57d076245eb3e',
            'label' => 'Short Code de formulario',
            'name' => 'shorcode_sorteo',
            'type' => 'textarea',
            'instructions' => 'Formulario solo numero de tarjeta: <br>
[contact-form-7 id="302" title="Formulario de Sorteo"] <br> <br>

Formulario numero de tarjeta + Fecha de nacimiento: <br>
[contact-form-7 id="494" title="Formulario de Sorteo con Fecha Nac"]

',
            'required' => 0,
            'conditional_logic' => array(
              array(
                array(
                  'field' => 'field_57d075f45eb3d',
                  'operator' => '==',
                  'value' => 'Si',
                ),
              ),
            ),
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '[contact-form-7 id="302" title="Formulario de Sorteo"]',
            'placeholder' => '',
            'maxlength' => '',
            'rows' => '',
            'new_lines' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57d180601c7e0',
            'label' => 'Estado de promoción',
            'name' => 'estado_de_promocion',
            'type' => 'select',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'choices' => array(
              'Actual' => 'Actual',
              'Proximamente' => 'Proximamente',
              'Finalizada' => 'Finalizada',
            ),
            'default_value' => array(
              0 => 'Actual',
            ),
            'allow_null' => 0,
            'multiple' => 0,
            'ui' => 0,
            'ajax' => 0,
            'placeholder' => '',
            'disabled' => 0,
            'readonly' => 0,
          ),
        ),
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '248',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '280',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '285',
        ),
      ),
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '289',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

  acf_add_local_field_group(array(
    'key' => 'group_57cb335f624a7',
    'title' => 'Qué es ABC',
    'fields' => array(
      array(
        'key' => 'field_57cb33667ffa3',
        'label' => 'Seccion \'Que es..\'',
        'name' => '',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57cb3565696de',
        'label' => 'Imagen principal',
        'name' => 'imagen_principal',
        'type' => 'image',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 30,
          'class' => '',
          'id' => '',
        ),
        'return_format' => 'url',
        'preview_size' => 'thumbnail',
        'library' => 'all',
        'min_width' => '',
        'min_height' => '',
        'min_size' => '',
        'max_width' => '',
        'max_height' => '',
        'max_size' => '',
        'mime_types' => '',
      ),
      array(
        'key' => 'field_57cb35aa696df',
        'label' => 'Titular',
        'name' => 'titular',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 70,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb35b3696e0',
        'label' => 'Descripción',
        'name' => 'descripcion',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'basic',
        'media_upload' => 0,
      ),
      array(
        'key' => 'field_57cb361a696e1',
        'label' => 'Lista de íconos',
        'name' => 'lista_de_iconos',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => 3,
        'max' => 3,
        'layout' => 'block',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57cb363c696e2',
            'label' => 'Imágen',
            'name' => 'imagen',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 30,
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '.jpg, .png, .gif',
          ),
          array(
            'key' => 'field_57cb3662696e3',
            'label' => 'Título',
            'name' => 'titulo',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 70,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cb3671696e4',
            'label' => 'Descripción',
            'name' => 'descripcion',
            'type' => 'textarea',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'maxlength' => '',
            'rows' => '',
            'new_lines' => 'br',
            'readonly' => 0,
            'disabled' => 0,
          ),
        ),
      ),
      array(
        'key' => 'field_57cb3a8930e41',
        'label' => 'Boton - Texto',
        'name' => 'boton_texto',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb3a9d30e42',
        'label' => 'Boton - Enlace',
        'name' => 'boton_enlace',
        'type' => 'url',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 50,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
      ),
      array(
        'key' => 'field_57cb33787ffa4',
        'label' => 'Seccion \'Por que..\'',
        'name' => '_copiar',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57cb40ed20c52',
        'label' => 'Titular',
        'name' => 'titular_porque',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 70,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb412020c53',
        'label' => 'Lista de íconos',
        'name' => 'lista_de_iconos_porque',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => 1,
        'max' => 6,
        'layout' => 'row',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57cb412020c56',
            'label' => 'Descripción',
            'name' => 'descripcion',
            'type' => 'wysiwyg',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'tabs' => 'all',
            'toolbar' => 'full',
            'media_upload' => 0,
          ),
        ),
      ),
      array(
        'key' => 'field_57cb418220c57',
        'label' => 'Bajada de texto',
        'name' => 'bajada_texto',
        'type' => 'textarea',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 100,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'maxlength' => '',
        'rows' => '',
        'new_lines' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb33887ffa5',
        'label' => 'Seccion \'Beneficios\'',
        'name' => '_copiar',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57cb41a420c58',
        'label' => 'Titular',
        'name' => 'titular_beneficios',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => 70,
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
        'maxlength' => '',
        'readonly' => 0,
        'disabled' => 0,
      ),
      array(
        'key' => 'field_57cb41b820c59',
        'label' => 'Lista de íconos',
        'name' => 'lista_de_iconos_beneficios',
        'type' => 'repeater',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'collapsed' => '',
        'min' => 1,
        'max' => 6,
        'layout' => 'block',
        'button_label' => 'Agregar Fila',
        'sub_fields' => array(
          array(
            'key' => 'field_57cb41d820c5b',
            'label' => 'Icono',
            'name' => 'icono',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 30,
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'url',
            'preview_size' => 'thumbnail',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '.jpg, .gif, .png',
          ),
          array(
            'key' => 'field_57cb41f820c5c',
            'label' => 'Titular',
            'name' => 'titular',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 70,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cb41b920c5a',
            'label' => 'Descripción',
            'name' => 'descripcion',
            'type' => 'textarea',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'maxlength' => '',
            'rows' => '',
            'new_lines' => 'br',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cb420b20c5d',
            'label' => 'Boton - Texto',
            'name' => 'boton_texto',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
            'maxlength' => '',
            'readonly' => 0,
            'disabled' => 0,
          ),
          array(
            'key' => 'field_57cb421820c5e',
            'label' => 'Boton - Enlace',
            'name' => 'boton_enlace',
            'type' => 'url',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => 50,
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'placeholder' => '',
          ),
        ),
      ),
      array(
        'key' => 'field_57cb9e581c785',
        'label' => 'Seccion \'Slider\'',
        'name' => '_copiar',
        'type' => 'tab',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'placement' => 'top',
        'endpoint' => 0,
      ),
      array(
        'key' => 'field_57cb9e641c786',
        'label' => 'Codigo Slider',
        'name' => 'codigo_slider',
        'type' => 'wysiwyg',
        'instructions' => '',
        'required' => 1,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'tabs' => 'all',
        'toolbar' => 'full',
        'media_upload' => 0,
      ),
    ),
    'location' => array(
      array(
        array(
          'param' => 'page',
          'operator' => '==',
          'value' => '5',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'acf_after_title',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',
    'hide_on_screen' => array(
      0 => 'the_content',
    ),
    'active' => 1,
    'description' => '',
  ));

endif;

function abcoro_get_the_password_form($post = 0)
{
  $post = get_post($post);
  $label = 'pwbox-' . (empty($post->ID) ? rand() : $post->ID);
  $output = '<form action="" class="post-password-form" method="post">
    <p>' . __('This content is password protected. To view it please enter your password below:') . '</p>
    <p><label for="' . $label . '">' . __('Password:') . ' <input name="post_password" id="' . $label . '" type="password" size="20" /></label> <input type="submit" name="Submit" value="' . esc_attr_x('Enter', 'post password form') . '" /></p></form>
    ';
  return apply_filters('the_password_form', $output);
}


function abcoro_validate_post_pass()
{
  require_once ABSPATH . WPINC . '/class-phpass.php';
  $hasher = new PasswordHash(8, true);
  $expire = apply_filters('post_password_expires', time() + 10 * DAY_IN_SECONDS);
  $secure = ('https' === parse_url(home_url(), PHP_URL_SCHEME));
  setcookie('wp-postpass_' . COOKIEHASH, $hasher->HashPassword(wp_unslash($_POST['post_password'])), $expire, COOKIEPATH, COOKIE_DOMAIN, $secure);

  wp_safe_redirect(wp_get_referer());
  exit();
}


add_filter('wpcf7_validate_text*', 'custom_numero_tarjeta_confirmation_validation_filter', 20, 2);

function custom_numero_tarjeta_confirmation_validation_filter($result, $tag)
{
  $tag = new WPCF7_Shortcode($tag);

  if ('numerotarjeta' == $tag->name) {
    // $re = '/^[0-9]{4}[ ][0-9]{4}[ ][0-9]{4}[ ][0-9]{4}$/m';
    $re = '/^[0-9]{4}[0-9]{4}[0-9]{4}[0-9]{4}$/m';
    // $str = '1234 1234 1234 1234';
    $str = $_POST['numerotarjeta'];
    preg_match_all($re, $str, $matches, PREG_SET_ORDER, 0);

    if (empty($matches)) {
      $result->invalidate($tag, "El número de tarjeta no es válido");
    }
  }
  return $result;
}

//**
//* Funcionalidad para la analitica servisio cabecera y pies de abc
//**
function get_string_between($string, $start, $end)
{
  $string = ' ' . $string;
  $ini = strpos($string, $start);
  if ($ini == 0) {
    return '';
  }
  $ini += strlen($start);
  $len = strpos($string, $end, $ini) - $ini;
  return substr($string, $ini, $len);
}
function getUrlServicio()
{
  $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=desktop';
  $useragent = $_SERVER['HTTP_USER_AGENT'];
  if (preg_match("/mobile/i", $useragent)) {
    $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=mobile';
  } elseif (preg_match("/tablet/i", $useragent)) {
    $urlServicioCabPie = 'https://www.abc.es/api/headers/skeleton.html?type=abc-multisite-desktop-wp&section=blog&device=tablet';
  }
  return $urlServicioCabPie;
}

function setTagging($text)
{
  $slug = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  global $post;
  $tipoDispositivo = (wp_is_mobile()) ? 'm' : '';

  $home = "https://oferplanblog.abc.es/";
  $conciertos = "https://oferplanblog.abc.es/conciertos/";
  $teatro = "https://oferplanblog.abc.es/teatro/";
  $eventos = "https://oferplanblog.abc.es/eventos/";

  $seccion = 'tarjeta-oro';
  $subseccion1 = '';
  $titular = 'portadilla';
  $tipoDominio = '1';
  $plataformaContenido = '';
  $tipoContenido = 'portadilla';
  $idNoticia = '';
  $idioma = 'es';
  $edicion = 'nacional';
  $slot = '';
  $sistemaPublicacion = 'wordpress';
  $scrollInfinito = 'false';
  $tipoContenidoA = 'noticia';

  echo '<!--' . $slug . '-->';

  switch ($slug) {
    case "https://tarjeta-oro.abc.es/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'home';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/beneficios-abc-oro/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'beneficios';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/preguntas-frecuentes/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'preguntas-frecuentes';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/contactanos/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'contacto';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/solicitar-mi-tarjeta-abc-oro/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'solicitar-tarjeta';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/activar-mi-tarjeta-abc-oro/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'activar-tarjeta';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
    case "https://tarjeta-oro.abc.es/pedir-duplicado-abc-oro/":
      $seccion = 'tarjeta-oro';
      $subseccion1 = 'duplicado-tarjeta';
      $titular = 'portadilla';
      $tipoDominio = '1';
      $plataformaContenido = $tipoDispositivo;
      $tipoContenido = 'portadilla';
      $idNoticia = $post->ID;
      $idioma = 'es';
      $edicion = 'nacional';
      $slot = '';
      $sistemaPublicacion = 'wordpress';
      $scrollInfinito = 'false';
      $tipoContenidoA = 'portadilla';
      break;
  }


  $text = str_replace("'voc_se': ''", "'voc_se': '$seccion'", $text);
  $text = str_replace("'voc_s1': ''", "'voc_s1': '$subseccion1'", $text);
  $text = str_replace("'voc_tn': 'portadilla'", "'voc_tn': '$titular'", $text);
  $text = str_replace("'voc_pr': '1'", "'voc_pr': '$tipoDominio'", $text);
  $text = str_replace("'voc_pl': 'm-responsive'", "'voc_pl': '$plataformaContenido'", $text);
  $text = str_replace("'voc_tc': 'portadilla'", "'voc_tc': '$tipoContenido'", $text);
  $text = str_replace("'idNoticia': ''", "'idNoticia': '$idNoticia'", $text);
  $text = str_replace("'voc_idi': 'es'", "'voc_idi': '$idioma'", $text);
  $text = str_replace("'voc_ed': ''", "'voc_ed': '$edicion'", $text);
  $text = str_replace("'slot': ''", "'slot': '$slot'", $text);
  $text = str_replace("'voc_pu': 'methode'", "'voc_pu': '$sistemaPublicacion'", $text);
  $text = str_replace("'scrollInfinito': ''", "'scrollInfinito': '$scrollInfinito'", $text);
  $text = str_replace("'voc_tcnew': 'portadilla'", "'voc_tcnew': '$tipoContenidoA'", $text);

  return $text;
}

function analyticHeader()
{
  $fullstring = file_get_contents(getUrlServicio(), true);
  $head = get_string_between($fullstring, '<!-- init vocento config -->', '<!-- end vocento config -->');
  $head = setTagging($head);
  echo $head;
}
add_action('analytical_header', 'analyticHeader', 10, 0);

function analyticBody()
{
  $fullstring = file_get_contents(getUrlServicio(), true);
  $body = get_string_between($fullstring, '<!-- init trackingBody -->', '<!-- end trackingBody -->');
  echo $body;
}
add_action('analytical_body', 'analyticBody', 10, 0);

function analyticFooter()
{
  $fullstring = file_get_contents(getUrlServicio(), true);
  $footer = get_string_between($fullstring, '<!-- init jsFooter -->', '<!-- end jsFooter -->');
  echo $footer;
}
add_action('analytical_footer', 'analyticFooter', 10, 0);


add_action('admin_init', function () {
  // Redirect any user trying to access comments page
  global $pagenow;

  if ($pagenow === 'edit-comments.php') {
    wp_redirect(admin_url());
    exit;
  }

  // Remove comments metabox from dashboard
  remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

  // Disable support for comments and trackbacks in post types
  foreach (get_post_types() as $post_type) {
    if (post_type_supports($post_type, 'comments')) {
      remove_post_type_support($post_type, 'comments');
      remove_post_type_support($post_type, 'trackbacks');
    }
  }
});

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);

// Remove comments page in menu
add_action('admin_menu', function () {
  remove_menu_page('edit-comments.php');
});

// Remove comments links from admin bar
add_action('init', function () {
  if (is_admin_bar_showing()) {
    remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
  }
});
