<?php

add_theme_support('post-thumbnails');

function register_my_menus()
{
  register_nav_menus(
    array(
      'main-menu' => __('Menu principal'),
      'bottom-menu' => __('Menu Pie'),
      'menu-top'  => __('Menu cabecera')
    )
  );
}

add_action('init', 'register_my_menus');

$vote_status = get_option('supersanos_votes__activate');
if (empty($vote_status)) {
  $vote_status = 'activated';
}

function is_active_vote()
{
  $vote_status = get_option('supersanos_votes__activate');
  return $vote_status !== 'deactivated';
}

function supersanos__admin()
{
  if ($_POST['supersanos_votes__update'] == 'Y') {
    $supersanos_votes__activate = $_POST['supersanos_votes__activate'];
    update_option('supersanos_votes__activate', $supersanos_votes__activate);
  } else {
    $supersanos_votes__activate = get_option('supersanos_votes__activate');
  } ?>
  <div class="wrap">
    <h1>Desactivación de Votos</h1>
    <form name="supersanos_votes__services_form" method="post" action="<?php echo str_replace('%7E', '~', $_SERVER['REQUEST_URI']); ?>">
      <input type="hidden" name="supersanos_votes__update" value="Y">
      <h4>Desactivar el sistema de votación</h4>
      <p>
        <label for="supersanos_votes__activate">Servicio de login</label>
        <select name="supersanos_votes__activate">
          <option value="activated" <?php if ($supersanos_votes__activate == 'activated') : ?> selected="selected" <?php endif; ?>>Votaciones activadas</option>
          <option value="deactivated" <?php if ($supersanos_votes__activate == 'deactivated') : ?> selected="selected" <?php endif; ?>>Votaciones desactivadas</option>
        </select>
      </p>
      <p class="submit">
        <input type="submit" name="Submit" value="Actualizar" />
      </p>
    </form>
  </div>
<?php
}

function supersanos__admin_actions()
{
  add_options_page("Activación votaciones", "Activación votaciones", 'manage_options', "activacion_votaciones", "supersanos__admin");
}

add_action('admin_menu', 'supersanos__admin_actions');

/* permitir subir archivos con extensión svg*/
add_filter('upload_mimes', 'custom_upload_mimes');
function custom_upload_mimes($existing_mimes = array())
{
  // Add the file extension to the array
  $existing_mimes['svg'] = 'image/svg+xml';
  $existing_mimes['svgz'] = 'image/svg+xml';
  $existing_mimes['mov'] = 'video/quicktime';
  $existing_mimes['mp4'] = 'video/mp4';
  $existing_mimes['avi'] = 'video/x-msvideo';
  return $existing_mimes;
}

function theme_slug_widgets_init()
{
  register_sidebar(array(
    'name' => __('Footer sidebar 1', 'supersanos'),
    'id' => 'sidebar-1',
    'description' => __('Estos widgets saldrán en footer.', 'supersanos'),
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h4 class="widgettitle">',
    'after_title'   => '</h4>',
  ));
}

add_action('widgets_init', 'theme_slug_widgets_init');

function vote_create()
{

  global $wpdb;
  $table_name = $wpdb->prefix . "supersanos_votes";
  global $charset_collate;
  $charset_collate = $wpdb->get_charset_collate();
  global $db_version;

  if ($wpdb->get_var("SHOW TABLES LIKE '" . $table_name . "'") !=  $table_name) {
    $create_sql = "CREATE TABLE " . $table_name . " (
      supersanos_vote_id INT(11) NOT NULL auto_increment,
      supersanos_vote_postid INT(11) NOT NULL ,
      supersanos_vote_timestamp VARCHAR(15) NOT NULL,
      supersanos_vote_username VARCHAR(50) NOT NULL,
      supersanos_vote_userid int(10) NOT NULL default '0',
      PRIMARY KEY (supersanos_vote_id)) $charset_collate;";
  }
  require_once(ABSPATH . "wp-admin/includes/upgrade.php");
  dbDelta($create_sql);

  //register the new table with the wpdb object
  if (!isset($wpdb->supersanos_votes)) {
    $wpdb->supersanos_votes = $table_name;
    //add the shortcut so you can use $wpdb->stats
    $wpdb->tables[] = str_replace($wpdb->prefix, '', $table_name);
  }
}
add_action('init', 'vote_create');

function supersanos_receta_create($data, $files)
{

  try {


    $video_name   = $data['inscription__recipe_name'];
    $uploadedfile = $files['ibenic_file_upload'];

    $metaData = array(
      'name' => substr($video_name, 0, 7) . ' ...',
      'description' => 'supersanos'
    );

    if (!file_exists(ABSPATH . '/wp-content/uploads/vocentobc/')) {
      mkdir(ABSPATH . '/wp-content/uploads/vocentobc/', 0777, true);
    }

    $uploads_dir = ABSPATH . 'wp-content/uploads/vocentobc/temp';

    if (!file_exists($uploads_dir)) {
      mkdir($uploads_dir, 0777, true);
    }

    $name = basename($files['ibenic_file_upload']);
    $newname = date("Ymd-His-") . $name;

    rename($files['ibenic_file_upload'], $uploads_dir . '/' . $newname);


    $tags = array("supersanos_2017", "X:No_Publicar");

    /* BRIGHTCOVE upload */

    require_once(__DIR__ . '/vendor/brightcove.php');

    $url = get_bloginfo('wpurl') . '/wp-content/uploads/vocentobc/temp/';
    $bc = new Brightcove('12a8619d-149e-4217-a09d-09b90c0cefb4', 'iZJ_7J-wiHFiOIb_vgLcy7rObKgwDdJJQJRO2qBMlYT_1XOMqG0bA6ae3c-YciUD4PhPYLIRFfvo4vyKd0lZrw', '55814260001', $tags, $url);
    $bc->setHost(get_bloginfo('wpurl'));
    $uploadedfileURL = get_bloginfo('wpurl') . '/wp-content/uploads/vocentobc/temp/' . $newname;
    $idVideo = $bc->createVideo($uploadedfileURL, $metaData);

    //echo "Upload URL: ".$uploadedfileURL."\n";
    //echo "idVideo : ".$idVideo."\n";
    //echo "host : ".get_bloginfo('wpurl')."\n";

  } catch (Exception $e) {
    $file =  get_bloginfo('wpurl') . '/wp-content/uploads/vocentobc/temp/' . 'brigthcove.log';
    $message = 'Excepción capturada: ' .  $e->getMessage() . "\n";
    file_put_contents($file, $message, FILE_APPEND);
    die();
  }

  $post_id =  wp_insert_post(array(
    'post_title'  => $data['inscription__recipe_name'],
    'post_type'   => 'receta',
    'post_status' => 'draft'
  ));

  update_field('video_local', $newname, $post_id);
  update_field('video_id', $idVideo, $post_id);
  update_field('validada', false, $post_id);
  update_field('url_previw_video', $idVideo, $post_id);
  update_field('votos', 0, $post_id);

  update_field('nombre_del_equipo', $data['inscription__team_name'], $post_id);

  update_field('nombre_adulto', $data['inscription__name'], $post_id);
  update_field('apellidos_adulto', $data['inscription__surname'], $post_id);
  update_field('email_adulto', $data['inscription__email'], $post_id);
  update_field('telefono', $data['inscription__phone'], $post_id);

  update_field('nombre_menor_1', $data['inscription__child_name'], $post_id);
  update_field('apellidos_menor_1', $data['inscription__child_surname'], $post_id);
  update_field('fecha-menor1', $data['fecha-menor1'], $post_id);
  update_field('nombre_menor_2', $data['inscription__child_name_2'], $post_id);
  update_field('apellidos_menor_2', $data['inscription__child_surname_2'], $post_id);
  update_field('fecha-menor2', $data['fecha-menor2'], $post_id);

  update_field('ingredientes', $data['inscription__ingredients'], $post_id);
  update_field('preparacion', $data['description'], $post_id);
}

add_action("wpcf7_before_send_mail", "wpcf7_inscription_vote");

function supersanos_vote_create($data)
{

  if (!is_active_vote()) {
    return "Las votaciones ya han sido desactivadas";
  }

  global $wpdb;
  $table_name = $wpdb->prefix . "supersanos_votes";
  $checkquery  = "SELECT * FROM `" . $table_name . "` WHERE `supersanos_vote_username` = '" . $data['vote__email'] . "' AND `supersanos_vote_timestamp` = '" . date("Ymd") . "'";

  $ipquery = $wpdb->get_results($checkquery);

  $cuantos = 0;
  foreach ($ipquery as $key => $value) {
    $cuantos++;
  }

  if ($cuantos > 0) {
    return "Ya ha votado hoy. Vuelva a votar mañana.";
  } else {
    $insertItem = $wpdb->insert($table_name, array(
      'supersanos_vote_postid' => $data['vote__postid'],
      'supersanos_vote_timestamp' => date("Ymd"),
      'supersanos_vote_username' => $data['vote__email'],
      'supersanos_vote_userid' => (is_int($data['vote__userid'])) ? $data['vote__userid'] : 0
    ));
    $ums = $wpdb->get_results("SELECT * FROM $table_name");

    setup_postdata($data['vote__postid']);
    $count = (int) get_field('votos', $data['vote__postid']);
    // increase
    $count++;
    // update
    update_field('votos', $count, $data['vote__postid']);

    return "Gracias por su voto";
  }
}

function wpcf7_inscription_vote($cf7)
{
  $wpcf = WPCF7_ContactForm::get_current();
  $submission = WPCF7_Submission::get_instance();
  if ($wpcf->id == 42) {
    $wpcf->skip_mail = true;
    if ($submission) {
      $posted_data = $submission->get_posted_data();
      $uploaded_files = $submission->uploaded_files();
      $_SESSION['current_wpcf'] = $posted_data;
      supersanos_receta_create($posted_data, $uploaded_files);
    }
  } else if ($wpcf->id == 41 && $submission) {
    $wpcf->skip_mail = true;
    $posted_data = $submission->get_posted_data();
    $_SESSION['current_error'] = supersanos_vote_create($posted_data);
  }
  return $wpcf;
}


add_filter("wpcf7_ajax_json_echo", function ($response, $result) {
  if (isset($_SESSION['current_wpcf'])) {
    $response["message"] = "Su inscripción ha sido enviada para validación";
    $response["result"] = json_encode($_SESSION['current_wpcf']);
    session_destroy();
  }
  if (isset($_SESSION['current_error'])) {
    $response["message"] = $_SESSION['current_error'];
    $response["error"] = $_SESSION['current_error'];
    session_destroy();
  }
  return $response;
});

add_filter('wpcf7_form_action_url', 'wpcf7_custom_form_action_url');
function wpcf7_custom_form_action_url()
{
  if ($wpcf->id == 42) {
    return '//www.abc.es/familia/supersanos/concurso/inscripcion/';
  } else {
    return '#';
  }
}


function VC_replace_domain($content)
{

  if (is_single() || is_page() || is_home() || is_404() && !is_admin()) {

    $urlpars = parse_url($content);

    if (is_admin()) {
      return $content;
    }

    if (strpos($content, 'supersanos3ed.abc.es') > 0) {
      return "//www.abc.es/familia/supersanos/concurso" . $urlpars["path"];
    } else {
      return $content;
    }
  } else {
    return $content;
  }
}

function VC_replace_domain2($content)
{

  $urlpars = parse_url($content);
  return "//www.abc.es/familia/supersanos/concurso" . $urlpars["path"];
  /*if( strpos($urlpars["path"], "supersanos3ed.abc.es") > 0 )
      {
        return "//www.abc.es/familia/supersanos/concurso/".$urlpars["path"];
      }else{       
        return $content;
      }*/
}

add_filter('nav_menu_link_attributes', 'filter_function_name', 10, 3);

function filter_function_name($atts, $item, $args)
{
  $slug = $atts['href'];
  $atts['href'] = str_replace("supersanos3ed.abc.es", "//www.abc.es/familia/supersanos/concurso", $slug);
  return $atts;
}

function cleanString($text)
{
  $utf8 = array(
    '/[áàâãªä]/u'   =>   'a',
    '/[ÁÀÂÃÄ]/u'    =>   'A',
    '/[ÍÌÎÏ]/u'     =>   'I',
    '/[íìîï]/u'     =>   'i',
    '/[éèêë]/u'     =>   'e',
    '/[ÉÈÊË]/u'     =>   'E',
    '/[óòôõºö]/u'   =>   'o',
    '/[ÓÒÔÕÖ]/u'    =>   'O',
    '/[úùûü]/u'     =>   'u',
    '/[ÚÙÛÜ]/u'     =>   'U',
    '/ç/'           =>   'c',
    '/Ç/'           =>   'C',
    '/ñ/'           =>   'n',
    '/Ñ/'           =>   'N',
    '/:/'           =>   '',
    '/_/'           =>   '-', // UTF-8 hyphen to "normal" hyphen
    '/[’‘‹›‚]/u'    =>   ' ', // Literally a single quote
    '/[“”«»„]/u'    =>   ' ', // Double quote
    '/ /'           =>   ' ', // nonbreaking space (equiv. to 0x160)
  );
  return preg_replace(array_keys($utf8), array_values($utf8), $text);
}


add_filter('script_uri', 'VC_replace_domain');
add_filter('stylesheet_uri', 'VC_replace_domain');
add_filter('bloginfo_url', 'VC_replace_domain');
add_filter('bloginfo', 'VC_replace_domain');
add_filter('post_link', 'VC_replace_domain');
add_filter('category_link', 'VC_replace_domain');
add_filter('category_feed_link', 'VC_replace_domain');
add_filter('wp_get_attachment_url', 'VC_replace_domain2');
add_filter('wp_get_attachment_thumb_url', 'VC_replace_domain2');
add_filter('post_comments_feed_link', 'VC_replace_domain');
add_filter('author_link', 'VC_replace_domain');
add_filter('author_feed_link', 'VC_replace_domain');
add_filter('plugins_url', 'VC_replace_domain');
add_filter('bloginfo_rss', 'VC_replace_domain');
add_filter('home_url', 'VC_replace_domain');
add_filter('script_loader_src', 'VC_replace_domain');
add_filter('style_loader_src', 'VC_replace_domain');
add_filter('stylesheet_directory_uri', 'VC_replace_domain');
add_filter('site_url', 'VC_replace_domain');
add_filter('template_directory_uri', 'VC_replace_domain');
add_filter('esc_url', 'VC_replace_domain');


/*
add_action( 'wp_print_scripts', 'wsds_detect_enqueued_scripts' );
function wsds_detect_enqueued_scripts() {
	global $wp_scripts;
	foreach( $wp_scripts->queue as $handle ) :
		echo $handle . ' | ';
	endforeach;
}*/

add_filter('script_loader_tag', 'add_id_to_script', 10, 3);
function add_id_to_script($tag, $handle, $src)
{
  // The handles of the enqueued scripts we want to defer
  $defer_scripts = array(
    'contact-form-7',
    'jquery',
    'tp-tools',
    'revmin',
    'vcanly-adblock-checker',
    'vcanly-normat'
  );

  /*
  $src = str_replace( $_SERVER[HTTP_HOST], "//www.abc.es/familia/supersanos/concurso/", $src );
      return '<script src="' . $src . '" defer="defer" type="text/javascript"></script>' . "\n";*/

  if (in_array($handle, $defer_scripts)) {
    $src = str_replace($_SERVER[HTTP_HOST], "//www.abc.es/familia/supersanos/concurso/", $src);
    return '<script src="' . $src . '" defer="defer" type="text/javascript"></script>' . "\n";
  }

  return $tag;
}

add_action('add_meta_boxes', 'dariobf_metabox');
function dariobf_metabox()
{
  add_meta_box('preview-video-brigthcove', 'Previsualizar Video', 'preview_video_brigthcove', 'receta', 'side', 'low');
}

function preview_video_brigthcove()
{
  $url = get_field('video_id', $data['url_previw_video']);
?>
  <p>
    <a href="//players.brightcove.net/55814260001/rkDAq3Wf_default/index.html?videoId=<?php echo $url; ?>" target="_blank">Vista previa del video</a>
  </p>
<?php
}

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
