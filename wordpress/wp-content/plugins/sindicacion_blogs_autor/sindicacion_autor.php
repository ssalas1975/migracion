<?php

/*
Plugin Name: Sindicacion Blogs
Plugin URI:
Description: Este plugin genera XML para cada uno de los post pertenecientes a los blogs autor y que han seleccionado esta propiedad
Author: Jose Antonio Rodriguez
Version: 1.0
Author URI: http://www.opensistemas.com
 */


class XML_Sindicacion
{
    public function __construct()
    {
        //declare hooks
        add_action('admin_menu', array($this, 'sindicarBlogs'));
        /* Hook cuando enviamos como borrador a un post */
        add_action('wp_trash_post', array($this, 'eliminarSindicador'));
        add_action('save_post', array($this, 'enviarSindicador'));
        /* Hook cuando publicacimos un post */
        add_action('publish_post', array($this, 'enviarSindicador'));
        /* Hook cuando borramos un post */
        add_action('delete_post', array($this, 'eliminarSindicador' ));
        /* Hook cuando deja de encontrarse como borrador */
        add_action('untrash_post', array($this, 'enviarSindicador' ));
        add_action('publish_to_pending', array($this, 'eliminarSindicador' ));
        add_action('publish_to_draft', array($this, 'eliminarSindicador' ));
        add_action('draft_to_publish', array($this, 'enviarSindicador'));
        add_action('pending_to_publish', array($this, 'enviarSindicador'));
        add_action('publish_future_post', array($this, 'enviarSindicador'));

        add_action('wp_ajax_sindicacion_data_action', array($this, 'ajax_sindicacion_data_action'));
        add_action('admin_enqueue_scripts', array($this, 'vcaa_load_scripts'));
    }


    // Funcion que se encarga de generar el XMl pertinente he enviarlo al sindicador para los blogs.

    public function sindicarBLogs()
    {

        //if ($this->blogs_autor()){
        add_submenu_page('options-general.php', 'sindicarBlog', 'sindicarBlog', 'manage_options', 'sindicarBlog', array( $this, 'form_sindicacion' ));
        //}
    }

    // Pinta el checkbox para la sindicacion

    public function form_sindicacion()
    {
        $idBLog = get_current_blog_id();
        if (function_exists('switch_to_blog')) {
            switch_to_blog($idBLog);
        }

        $sindicado = get_option('sindicado');
        $actual_link = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];

        if ($_POST['update_sindicacion'] == 'true') {
            $this->sindicacion_update($idBLog);
        } ?>
		<div class='wrap'>
			<h2>Sindicación de blogs</h2>
			<form method="post" action="">
				<p>
					<input type="hidden" name="update_sindicacion" value="true" />
					<strong>Marca la casilla si deseas sindicar este blog</strong>
					<br />
					<br>
					<input type="checkbox" name="sindicado" size="45" <?php if (get_option('sindicado')) {
            echo "checked=".get_option('sindicado');
        } ?> />Sindicar este blog
					<br>
					<br>
					<button id="sindicacionBlogs" type="button">Sindicar Blog Completo</button>
					<br>
					<br>
					<input type="submit" class="button-primary" name="Submit" value="Guardar"/>
				</p>
			</form>

			<!-- Escribimos los mensajes cuando estamos sindicando todos los posts -->

			<div id="mensajeSindicar"></div>

			<span id="ajax_admin_options_nonce" class="hidden"><?php echo wp_create_nonce('ajax_admin_options_nonce'); ?></span>


		<?php
        if (function_exists('restore_current_blog')) {
            restore_current_blog();
        }
    }


    // Funcion para realizar lo que haga falta mientras sindicamos.

    public function ajax_sindicacion_data_action()
    {
        $result = new XML_Sindicacion();
        $valorDEvuelto = $result->sindicarTodos();
        die();
    }



    // Cargamos el fichero que se encargara de hacer el ajax

    public function vcaa_load_scripts()
    {
        global $vcaa_settings;
        wp_enqueue_script('sindicacion_autor', '/wp-content/plugins/sindicacion_blogs_autor/sindicacion_autor.js', array('jquery'));
    }


    // Funcion para actualizar los campos de la sindicacion

    public function sindicacion_update($idBLog)
    {
        // this is where validation would go
        if (function_exists('update_blog_option')) {
            update_blog_option($idBLog, 'sindicado', $_POST['sindicado']);
        } else {
            update_option('sindicado', $_POST['sindicado']);
        }
    }




    // Nos dice si un blog concreto pertenece al grupo de blogs de autor

    public function blogs_autor()
    {
        global $wpdb;
        $query = "select * from wp_blogs  WHERE deleted = 0";
        $query_results = $wpdb->get_results($query);
        $idBLog = get_current_blog_id();

        foreach ($query_results as $results) {
            if ($results->blog_id == $idBLog) {
                return 1;
            }
        }
        return 0;
    }


    // Funcion que se encgarga de enviar los datos al sindicador

    public function enviarSindicador($post_id)
    {
        $INVISIBLE_BLOGS=array(20);
    
        if (in_array(get_current_blog_id(), $INVISIBLE_BLOGS)) {
            return;
        }
        
        
        //global $post;
        $post = get_post($post_id);
        
        if (get_post_type($post_id) != "post") {
            return;
        }
        
        if (is_int($post_id) == false) {
            return;
        }
        
        $actual_link = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];
        $idBLog = get_current_blog_id();
        
        $page="";
        
        $date = date('Y-m-d H:i:s');
        $content=$date." | ".$post_id." | ".$idBLog;
        
        //if( $post_id == null || $post_id == " " || $post_id == "" )
        if (is_int($post_id) == false) {
            $content.=' | no tengo id';
        } else {
            $content.=' | si tengo id y es '.$post_id;
        }
        // Cambiamos al blog en el que nos encontramos
        $flag_edicion_rapida = 0;
        if (function_exists('switch_to_blog')) {
            switch_to_blog($idBLog);
        }

        /*$status = get_post_status( get_the_ID() );
        $id_post = get_the_ID();*/
        
        $status = get_post_status($post_id);
        $id_post = $post_id;
        
        if (get_post_type($post_id) != "post" ||  get_post_type($id_post) != "post") {
            return;
        }
        
        
        
        if (empty($status) || $status == "") {
            //$status = get_post_status( $post["ID"] );
            $status = get_post_status($post_id);
            //$id_post = $post["ID"];
            $id_post = $post_id;
            $flag_edicion_rapida = 1;
            $content.= " | status = ".$status;
        }
        if (empty($status) || $status == "") { //publicacion programada
            $flag_edicion_rapida = 0;
            $status = get_post_status($post_id);
            $id_post = $post_id;
            $post = get_post($post_id);
            $content.= " | status publicacion programada = ".$status;
        }

        if ($status == "publish" || $status == "new") {
            $content.= " | status = publicado-nuevo ";
            /*Comienza el IF */
            if (get_option('sindicado')) {
                $plugin_dir_path = WP_CONTENT_DIR;
                //$plugin_dir_path = "/tmp";
                $plugin_dir_path = $plugin_dir_path."/xmlfiles/";
                ////Creamos un directorio para almacenar el XML en caso de que este no exista.
                //if (!is_dir("/tmp/xmlfiles/")) {
                if (!is_dir($plugin_dir_path)) {
                    //   mkdir("/tmp/xmlfiles/");
                    mkdir($plugin_dir_path, 0777, true);
                }
                //START BUFFER
                ob_start();


                //$id_post = get_the_ID();
                $content_post = get_post($id_post);
                remove_filter('the_excerpt', 'wpautop');
                echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
                echo '<posts>'."\n";
                echo '<recid>';
                echo apply_filters('sindicador_recid', $idBLog.".".$id_post);
                echo '</recid>';
                echo '<id_blog>';
                echo apply_filters('sindicador_blogid', $idBLog);
                echo '</id_blog>'."\n";
                echo '<id_post>';
                echo $id_post;
                echo '</id_post>'."\n";
                apply_filters('paywall_sindicator', $id_post);
                echo '<tituloblog>';
                $titleBlog = get_bloginfo('name');
                echo '<![CDATA[';
                echo stripslashes($titleBlog);
                echo ']]>';
                echo '</tituloblog>'."\n";

                echo '<urlblog>';
                $urlBlog = get_site_url();
                $urlBlog = (substr($urlBlog, -1) != '/') ? $urlBlog.'/' : $urlBlog;
                echo '<![CDATA[';
                echo $urlBlog;
                echo ']]>';
                echo '</urlblog>'."\n";

                echo '<descripcionblog>';
                $description = get_bloginfo('description');
                echo '<![CDATA[';
                echo $description;
                echo ']]>';
                echo '</descripcionblog>'."\n";
                
                echo '<urlavatarblog>';
                
                $blogimage_id = get_option('abcblog_blog_image');
                $image_attributes = wp_get_attachment_image_src($blogimage_id);
                $src = $image_attributes[0];
                echo '<![CDATA[';
                echo $src;
                echo ']]>';
                echo '</urlavatarblog>'."\n";

                echo '<propietarioblog>'."\n";
                echo '<nombre>';
                $email = get_option('admin_email');
                $author = get_user_by('email', $email);
                echo '<![CDATA[';
                echo $author->display_name;
                echo ']]>';
                //$author = get_user_by_email( $email );
                echo '</nombre>'."\n";
                $obBlogAdmin = get_user_by('email', get_option('admin_email'));
                $avatar_tag = get_avatar($obBlogAdmin->user_email);
                $src_author = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($avatar_tag))->xpath("//img/@src"));
                echo '<urlavatar>';
                $email = get_option('admin_email');
                $html = get_avatar(get_the_author_meta($email), 64);
                $src = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($html))->xpath("//img/@src"));
                echo '<![CDATA[';
                //echo $src;
                echo $src_author;
                echo ']]>';
                echo '</urlavatar>'."\n";
                echo '<url>';
                echo '<![CDATA[';
                echo get_author_posts_url($author->ID);
                echo ']]>';
                echo '</url>'."\n";
                echo '</propietarioblog>'."\n";

                /*echo '<categoriablog>';

                $blog_topic =  vctopics_get_topic_by_slug(get_option('blog_topic'));
                $topic = $blog_topic->name;
                $id_topic=$blog_topic->id;
                echo '<nombre>';
                echo '<![CDATA[';
                echo $topic;
                echo ']]>';
                echo '</nombre>'."\n";
                echo '<id>';
                echo $id_topic;
                echo '</id>'."\n";

                echo '</categoriablog>'."\n";*/


                echo '<titulo>';

                echo '<![CDATA[';
                if (isset($_POST['post_title']) && $_POST['post_title'] != "") {
                    echo stripslashes($_POST['post_title']);
                } else {
                    echo stripslashes(get_the_title($id_post));
                }

                echo ']]>';
                echo '</titulo>'."\n";


                echo '<url>';
                echo '<![CDATA[';
                echo get_permalink($id_post);
                echo ']]>';
                echo '</url>'."\n";

                echo '<cuerpo>'."\n";
                echo '<![CDATA[';
                //echo ereg_replace("[:cntrl:]", "", remove_filter('the_content', $content_post->post_content));
                $cuerpo_temp = strip_shortcodes(preg_replace('/[\x00-\x1F\x7F]/', '', $content_post->post_content));
                echo preg_replace('/]]>/', ']]&gt;', $cuerpo_temp);
                //echo strip_shortcodes($this->normalize_str($content_post->post_content));
                echo ']]>';
                echo '</cuerpo>'."\n";

                // Autor del post
                echo '<autor>'."\n";

                echo '<nombre>';

                if ($flag_edicion_rapida == 0) {
                    $id = $post->post_author;
                } else {
                    $id = $post["post_author"];
                }
                
                $author_post = get_user_by('id', $id);
                echo '<![CDATA[';
                echo $author_post->display_name;
                echo ']]>';
                echo '</nombre>'."\n";

                echo '<urlavatar>';
                $email = $author_post->user_email;
                //$html = get_avatar(get_the_author_meta($email), 64);
                if ($flag_edicion_rapida == 0) {
                    $html = get_avatar($post->post_author);
                } else {
                    $html = get_avatar($post["post_author"]);
                }
                
                $src = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($html))->xpath("//img/@src"));
                echo '<![CDATA[';
                echo $src;
                echo ']]>';
                echo '</urlavatar>'."\n";

                echo '<url>';
                echo '<![CDATA[';
                echo get_author_posts_url($author_post->ID);
                echo ']]>';
                echo '</url>'."\n";

                echo '</autor>'."\n";

                //Fecha de publicacion
                echo '<fechapublicacion>';
                //the_time('Y-m-d');
                $time = get_the_time('Y-m-d', $id_post);
                $time = explode("-", $time);
                $dia = zeroise($time[2], 2);
                $mes = zeroise($time[1], 2);
                $anno = zeroise($time[0], 4);
                $time = $anno."-".$mes."-".$dia."T".get_the_time('H:i:s', $id_post)."Z";
                echo $time;
                echo '</fechapublicacion>'."\n";

                //Etiquetas del post
                echo '<etiquetas>';
                $posttags = get_the_tags();
                if ($posttags) {
                    foreach ($posttags as $tag) {
                        echo '<etiqueta>';
                        echo '<![CDATA[';
                        echo $tag->name;
                        echo ']]>';
                        echo '</etiqueta>'."\n";
                    }
                }
                echo '</etiquetas>'."\n";

                //Categorias del post
                echo '<categorias>';
                foreach ((get_the_category()) as $category) {
                    echo '<categoria>'."\n";
                    echo '<nombre>';
                    echo '<![CDATA[';
                    echo $category->cat_name;
                    echo ']]>';
                    echo '</nombre>'."\n";

                    echo '<id>';
                    echo $category->cat_ID;
                    echo '</id>';

                    echo '</categoria>'."\n";
                }
                echo '</categorias>'."\n";

                // Imagenes del Post
                echo '<imagenes>'."\n";

                $args = array(
                        'post_type' => 'attachment',
                        'post_mime_type' => 'image',
                        'post_parent' => $id_post,
                        'exclude'     => get_post_thumbnail_id()
                 );
                $id_destacada = get_post_thumbnail_id($id_post);
                $url_destacada = wp_get_attachment_image_src($id_destacada, $size="large");
                $caption_destacada = wp_get_attachment_metadata($id_destacada);
                $images = get_posts($args);
                if ($url_destacada) {
                    echo '<imagen>'."\n";
                    echo '<url>';
                    echo '<![CDATA[';
                    echo apply_filters('images_sindicador', $url_destacada[0]);
                    echo ']]>';
                    echo '</url>'."\n";
                    if ($caption_destacada['image_meta']['caption']) {
                        echo '<pie>';
                        echo '<![CDATA[';
                        echo $caption_destacada['image_meta']['caption'];
                        echo ']]>';
                        echo '</pie>'."\n";
                    }

                    echo '<destacada>';
                    echo "si";
                    echo '</destacada>'."\n";
                    echo '</imagen>'."\n";
                }
                foreach ($images as $image):
                    $image_loop = wp_get_attachment_image_src($image->ID, $size="large");
                echo '<imagen>'."\n";

                echo '<url>';
                echo '<![CDATA[';
                echo apply_filters('images_sindicador', $image_loop[0]);
                echo ']]>';
                echo '</url>'."\n";
                if ($image->post_excerpt) {
                    echo '<pie>';
                    echo '<![CDATA[';
                    echo $image->post_excerpt;
                    echo ']]>';
                    echo '</pie>'."\n";
                }
                echo '<destacada>';
                if (strcmp($url_destacada[0], $image_loop[0]) == 0) {
                    echo "si";
                } else {
                    echo "no";
                }
                echo '</destacada>'."\n";
                echo '</imagen>'."\n";
                endforeach;
                echo '</imagenes>'."\n";

                echo '<multimedia>'."\n";
                echo '<video>'."\n";
                echo '<url>';
                $videoIds = get_post_meta($id_post, 'bc_video_id', true);
                if (is_array($videoIds) && count($videoIds) > 0) {
                    echo implode(',', $videoIds);
                }
                echo '</url>'."\n";
                echo '</video>'."\n";
                echo '</multimedia>'."\n";
                //echo '<multimedia/>'."\n";
                echo '</posts>'."\n";

                //$nombre_blog = get_the_title(get_the_ID());
                $nombre_blog = get_the_title($post->ID);
                // Contenido del XML
                $page = ob_get_contents();
                $page=apply_filters('content_sindicador', $page);
                // URL del sindicador donde lo enviaremos
                $URL = $this->urlSindicar($actual_link);

                //NO necesitamos crear el.xml mandamos directamente el contenido
                //$fp = fopen($plugin_dir_path . $nombre_blog . ".xml", "w+");

                //fwrite($fp,$page);
                $content.= " | URL Sindicacon = ".$URL;
                //fclose($fp);
                // Envío de Datos al sindicador
                $ch = curl_init($URL);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml'));
                curl_setopt($ch, CURLOPT_POSTFIELDS, $page);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                $output = curl_exec($ch);
                
                
                if (!curl_errno($ch)) {
                    $info = curl_getinfo($ch);
                    $content.= " | http_code = ".$info['http_code']." | url ".$info['url'];
                } else {
                    $content.= " | error al ejecutar la llamada curl. ";
                }
                
                
                curl_close($ch);




                //Limpiamos la cache
                ob_end_clean();
            }

            /* Acaba el IF */
        }

        
        if (!file_exists(WP_CONTENT_DIR."/uploads/checksindicacion")) {
            mkdir(WP_CONTENT_DIR."/uploads/checksindicacion/");
        }
        
        file_put_contents(WP_CONTENT_DIR."/uploads/checksindicacion/log58d0f7578940bB.txt", $content."\n", FILE_APPEND);
        
        if ($page) {
            file_put_contents(WP_CONTENT_DIR."/uploads/checksindicacion/last.xml", $page."\n");
        }


        // Restauramos el blog en el que nos encotramos
        if (function_exists('restore_current_blog')) {
            restore_current_blog();
        }
    }

    // Funcion para sindicar todos los posts de un blog


    public function sindicarTodos()
    {
        global $wp;
        global $post;
        global $wp_query;
        
        
        
        
        $loop = new WP_Query(array( 'post_type' => 'post', 'posts_per_page' => -1, 'post_status' => 'publish'));
        while ($loop->have_posts()) :
            $loop->the_post();
        $actual_link = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];
        $idBLog = get_current_blog_id();
            
        // Cambiamos al blog en el que nos encontramos
        if (function_exists('switch_to_blog')) {
            switch_to_blog($idBLog);
        }


        $status = get_post_status(get_the_ID());

        if ($status == "publish" || $status == "new") {
            /*Comienza el IF */
            if (get_option('sindicado')) {
                $plugin_dir_path = WP_CONTENT_DIR;
                //$plugin_dir_path = "/tmp";
                $plugin_dir_path = $plugin_dir_path."/xmlfiles/";
                ////Creamos un directorio para almacenar el XML en caso de que este no exista.
                //if (!is_dir("/tmp/xmlfiles/")) {
                //if (!is_dir($plugin_dir_path)){
                //   mkdir("/tmp/xmlfiles/");
                //	mkdir($plugin_dir_path, 0777, true);
                //}
                //START BUFFER
                ob_start();


                $id_post = get_the_ID();
                $content_post = get_post($id_post);
                remove_filter('the_excerpt', 'wpautop');
                echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
                echo '<posts>'."\n";
                echo '<recid>';
                echo apply_filters('sindicador_recid', $idBLog.".".$id_post);
                echo '</recid>';
                echo '<id_blog>';
                echo apply_filters('sindicador_blogid', $idBLog);
                echo '</id_blog>'."\n";
                echo '<id_post>';
                echo $id_post;
                echo '</id_post>'."\n";

                echo '<tituloblog>';
                $titleBlog = get_bloginfo('name');
                echo '<![CDATA[';
                echo stripslashes($titleBlog);
                echo ']]>';
                echo '</tituloblog>'."\n";

                echo '<urlblog>';
                $urlBlog = get_site_url();
                $urlBlog = (substr($urlBlog, -1) != '/') ? $urlBlog.'/' : $urlBlog;
                echo '<![CDATA[';
                echo $urlBlog;
                echo ']]>';
                echo '</urlblog>'."\n";

                echo '<descripcionblog>';
                $description = get_bloginfo('description');
                echo '<![CDATA[';
                echo $description;
                echo ']]>';
                echo '</descripcionblog>'."\n";
                if (function_exists("get_blog_avatar")) {
                    echo '<urlavatarblog>';
                        
                    $blogimage_id = get_option('abcblog_blog_image');
                    $image_attributes = wp_get_attachment_image_src($blogimage_id);
                    $src = $image_attributes[0];
                    echo '<![CDATA[';
                    echo $src;
                    echo ']]>';
                    echo '</urlavatarblog>'."\n";
                }
                $obBlogAdmin = get_user_by('email', get_option('admin_email'));
                $avatar_tag = get_avatar($obBlogAdmin->user_email);
                $src_author = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($avatar_tag))->xpath("//img/@src"));
                echo '<propietarioblog>'."\n";
                echo '<nombre>';
                $email = get_option('admin_email');
                $author = get_user_by('email', $email);
                echo '<![CDATA[';
                echo $author->display_name;
                echo ']]>';
                //$author = get_user_by_email( $email );
                echo '</nombre>'."\n";
                echo '<urlavatar>';
                $email = get_option('admin_email');
                $html = get_avatar(get_the_author_meta($email), 64);
                $src = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($html))->xpath("//img/@src"));
                echo '<![CDATA[';
                //echo $src;
                echo $src_author;
                echo ']]>';
                echo '</urlavatar>'."\n";
                echo '<url>';
                echo '<![CDATA[';
                echo get_author_posts_url($author->ID);
                echo ']]>';
                echo '</url>'."\n";
                echo '</propietarioblog>'."\n";

                /*
                echo '<categoriablog>';

                $blog_topic =  vctopics_get_topic_by_slug(get_option('blog_topic'));
                $topic = $blog_topic->name;
                $id_topic=$blog_topic->id;
                echo '<nombre>';
                echo '<![CDATA[';
                echo $topic;
                echo ']]>';
                echo '</nombre>'."\n";
                echo '<id>';
                echo $id_topic;
                echo '</id>'."\n";

                echo '</categoriablog>'."\n";*/


                echo '<titulo>';
                echo '<![CDATA[';
                if (isset($_POST['post_title']) && $_POST['post_title'] != "") {
                    echo stripslashes($_POST['post_title']);
                } else {
                    echo stripslashes(get_the_title());
                }

                echo ']]>';
                echo '</titulo>'."\n";


                echo '<url>';
                echo '<![CDATA[';
                echo get_permalink($id_post);
                echo ']]>';
                echo '</url>'."\n";

                echo '<cuerpo>'."\n";
                echo '<![CDATA[';
                //echo ereg_replace("[:cntrl:]", "", remove_filter('the_content', $post->post_content));
                $cuerpo_temp = strip_shortcodes(preg_replace('/[\x00-\x1F\x7F]/', '', $post->post_content));
                echo preg_replace('/]]>/', ']]&gt;', $cuerpo_temp);
                //echo strip_shortcodes($this->normalize_str($post->post_content));
                echo ']]>';
                echo '</cuerpo>'."\n";

                // Autor del post
                echo '<autor>'."\n";

                echo '<nombre>';
                $id = $post->post_author;
                $author_post = get_user_by('id', $id);
                echo '<![CDATA[';
                echo $author_post->display_name;
                echo ']]>';
                echo '</nombre>'."\n";

                echo '<urlavatar>';
                $email = $author_post->user_email;
                //$html = get_avatar(get_the_author_meta($email), 64);
                if ($flag_edicion_rapida == 0) {
                    $html = get_avatar($post->post_author);
                } else {
                    $html = get_avatar($post["post_author"]);
                }
                    
                $src = (string) reset(simplexml_import_dom(DOMDocument::loadHTML($html))->xpath("//img/@src"));
                echo '<![CDATA[';
                echo $src;
                echo ']]>';
                echo '</urlavatar>'."\n";

                echo '<url>';
                echo '<![CDATA[';
                echo get_author_posts_url($author_post->ID);
                echo ']]>';
                echo '</url>'."\n";
                echo '</autor>'."\n";

                //Fecha de publicacion
                echo '<fechapublicacion>';
                //the_time('Y-m-d');
                $time = get_the_time('Y-m-d', $id_post);
                $time = explode("-", $time);
                $dia = zeroise($time[2], 2);
                $mes = zeroise($time[1], 2);
                $anno = zeroise($time[0], 4);
                $time = $anno."-".$mes."-".$dia."T".get_the_time('H:i:s', $id_post)."Z";
                echo $time;
                echo '</fechapublicacion>'."\n";

                //Etiquetas del post
                echo '<etiquetas>';
                $posttags = get_the_tags();
                if ($posttags) {
                    foreach ($posttags as $tag) {
                        echo '<etiqueta>';
                        echo '<![CDATA[';
                        echo $tag->name;
                        echo ']]>';
                        echo '</etiqueta>'."\n";
                    }
                }
                echo '</etiquetas>'."\n";

                //Categorias del post
                echo '<categorias>';
                foreach ((get_the_category()) as $category) {
                    echo '<categoria>'."\n";
                    echo '<nombre>';
                    echo '<![CDATA[';
                    echo $category->cat_name;
                    echo ']]>';
                    echo '</nombre>'."\n";

                    echo '<id>';
                    echo $category->cat_ID;
                    echo '</id>';

                    echo '</categoria>'."\n";
                }
                echo '</categorias>'."\n";

                // Imagenes del Post
                echo '<imagenes>'."\n";

                $args = array(
                            'post_type' => 'attachment',
                            'post_mime_type' => 'image',
                            'post_parent' => $id_post,
                            'exclude'     => get_post_thumbnail_id()
                     );
                $id_destacada = get_post_thumbnail_id($id_post);
                $url_destacada = wp_get_attachment_image_src($id_destacada, $size="large");
                $caption_destacada = wp_get_attachment_metadata($id_destacada);
                $images = get_posts($args);
                if ($url_destacada) {
                    echo '<imagen>'."\n";
                    echo '<url>';
                    echo '<![CDATA[';
                    echo apply_filters('images_sindicador', $url_destacada[0]);
                    echo ']]>';
                    echo '</url>'."\n";
                    if ($caption_destacada['image_meta']['caption']) {
                        echo '<pie>';
                        echo '<![CDATA[';
                        echo $caption_destacada['image_meta']['caption'];
                        echo ']]>';
                        echo '</pie>'."\n";
                    }

                    echo '<destacada>';
                    echo "si";
                    echo '</destacada>'."\n";
                    echo '</imagen>'."\n";
                }
                foreach ($images as $image):
                        $image_loop = wp_get_attachment_image_src($image->ID, $size="large");
                echo '<imagen>'."\n";

                echo '<url>';
                echo '<![CDATA[';
                echo apply_filters('images_sindicador', $image_loop[0]);
                echo ']]>';
                echo '</url>'."\n";
                if ($image->post_excerpt) {
                    echo '<pie>';
                    echo '<![CDATA[';
                    echo $image->post_excerpt;
                    echo ']]>';
                    echo '</pie>'."\n";
                }
                echo '<destacada>';
                if (strcmp($url_destacada[0], $image_loop[0]) == 0) {
                    echo "si";
                } else {
                    echo "no";
                }
                echo '</destacada>'."\n";
                echo '</imagen>'."\n";
                endforeach;
                echo '</imagenes>'."\n";

                echo '<multimedia>'."\n";
                echo '<video>'."\n";
                echo '<url>';
                $videoIds = get_post_meta($id_post, 'bc_video_id', true);
                if (is_array($videoIds) && count($videoIds) > 0) {
                    echo implode(',', $videoIds);
                }
                echo '</url>'."\n";
                echo '</video>'."\n";
                echo '</multimedia>'."\n";
                //echo '<multimedia/>'."\n";
                echo '</posts>'."\n";

                $nombre_blog = get_the_title(get_the_ID());
                // Contenido del XML
                $page = ob_get_contents();
                $page=apply_filters('content_sindicador', $page);
                // URL del sindicador donde lo enviaremos
                $URL = $this->urlSindicar($actual_link);

                //NO necesitamos crear el.xml mandamos directamente el contenido
                $fp = fopen($plugin_dir_path . $nombre_blog . ".xml", "w+");

                fwrite($fp, $page);

                fclose($fp);
                // Envío de Datos al sindicador
                $ch = curl_init($URL);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml'));
                curl_setopt($ch, CURLOPT_POSTFIELDS, $page);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                $output = curl_exec($ch);
                curl_close($ch);




                //Limpiamos la cache
                ob_end_clean();
            }

            /* Acaba el IF */
        }

        // Restauramos el blog en el que nos encotramos
        if (function_exists('restore_current_blog')) {
            restore_current_blog();
        }


        endwhile;
        wp_reset_query();

        return 1;
    }

    // Funcion para normalizar caracteres especiales

    public function normalize_str($str)
    {
        $invalid = array('Š'=>'S', 'š'=>'s', 'Đ'=>'Dj', 'đ'=>'dj', 'Ž'=>'Z', 'ž'=>'z',
        'Č'=>'C', 'č'=>'c', 'Ć'=>'C', 'ć'=>'c', 'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A',
        'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E', 'Ê'=>'E', 'Ë'=>'E',
        'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O',
        'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y',
        'Þ'=>'B', 'ß'=>'Ss', 'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a',
        'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e', 'ê'=>'e',  'ë'=>'e', 'ì'=>'i', 'í'=>'i',
        'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o', 'ô'=>'o', 'õ'=>'o',
        'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y',  'ý'=>'y', 'þ'=>'b',
        'ÿ'=>'y', 'Ŕ'=>'R', 'ŕ'=>'r', "`" => "'", "´" => "'", "„" => ",", "`" => "'",
        "´" => "'", "“" => "\"", "”" => "\"", "´" => "'", "&acirc;€™" => "'", "{" => "",
        "~" => "", "–" => "-", "’" => "'");
        
        $str = str_replace(array_keys($invalid), array_values($invalid), $str);
        
        return $str;
    }

    // Eliminar del Sindicador

    public function eliminarSindicador()
    {
        global $post;
        $actual_link = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];

        $idBLog = get_current_blog_id();
        //$idBLog = get_blog_details( $blog_id );
        $id_post = get_the_ID();
        $recid = $idBLog.".".$id_post;
        // Si el valor del id Post es vacio no se elimina el hook salto de una pagina o algo similar

        if (isset($id_post) || !empty($id_post)) {
            $URL = $this->urlSindicar($actual_link);
            $URL .= "?".$recid;
            // Peticion para eliminar del sindicador
            $ch = curl_init($URL);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: text/xml'));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $output = curl_exec($ch);
            curl_close($ch);
        }
    }

    // Genera la URL del sindicador dependiendo de en que medio nos encontremos

    public function urlSindicar($actual_link)
    {
        return  "http://pre.buscadorpbl.vocento.com/krammer/abc/v2/blogs/publish";

        if (!defined('KRAMMER_HOST')) {
            define('KRAMMER_HOST', 'http://buscadorpbl.srv.vocento.in');
        }
        
        if (strpos($actual_link, 'abc')) {
            $URL = KRAMMER_HOST . "/krammer/abc/v2/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'diariosur') > 0) {
            $URL = KRAMMER_HOST . "/krammer/elsur2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'diariovasco') > 0) {
            $URL = KRAMMER_HOST . "/krammer/dvasco2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'elcomercio') > 0) {
            $URL = KRAMMER_HOST . "/krammer/elcomercio2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'elcorreo') > 0) {
            $URL = KRAMMER_HOST . "/krammer/elcorreo2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'eldiariomontanes') > 0) {
            $URL = KRAMMER_HOST . "/krammer/dmontanes2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'elnortedecastilla') > 0) {
            $URL = KRAMMER_HOST . "/krammer/nortecas2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'hoy') > 0) {
            $URL = KRAMMER_HOST . "/krammer/hoy2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'ideal') > 0) {
            $URL = KRAMMER_HOST . "/krammer/ideal2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'larioja') > 0) {
            $URL = KRAMMER_HOST . "/krammer/larioja2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'lasprovincias') > 0) {
            $URL = KRAMMER_HOST . "/krammer/lasprovincias2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'laverdad') > 0) {
            $URL = KRAMMER_HOST . "/krammer/laverdad2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'lavozdigital') >0) {
            $URL = KRAMMER_HOST . "/krammer/lavozdigital/v2/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'elmundodecerca')>0) {
            $URL = KRAMMER_HOST . "/krammer/elcorreo2014/blogs/publish";
            return $URL;
        } elseif (strpos($actual_link, 'vidasolidaria')>0) {
            $URL = KRAMMER_HOST . "/krammer/elcorreo2014/blogs/publish";
            return $URL;
        } else {
            $URL = "";
            return ;
        }
    }
}

$pm = new XML_Sindicacion();

        ?>
