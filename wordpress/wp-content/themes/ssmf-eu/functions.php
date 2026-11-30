<?php
function mi_tema_setup() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'mi_tema_setup');


// Activar miniaturas
add_theme_support('post-thumbnails');



// Registrar menú principal
function mi_tema_registrar_menus() {
    register_nav_menus(array(
        'menu_principal' => __('Menú Principal', 'mi-tema'),
    ));
}
add_action('after_setup_theme', 'mi_tema_registrar_menus');



// Registrar .css
function mi_tema_enqueue_styles() {
    // 1️⃣ Encolar normalize.css primero
    wp_enqueue_style(
        'mi-tema-normalize', 
        get_template_directory_uri() . '/css/normalize.css',
        array(), // sin dependencias
        filemtime(get_template_directory() . '/css/normalize.css') // versión dinámica para cache-busting
    );

    // 2️⃣ Luego encolar el style.css principal, dependiente de normalize.css
    wp_enqueue_style(
        'mi-tema-style',
        get_stylesheet_uri(),
        array('mi-tema-normalize'), // 💡 se carga después de normalize.css
        filemtime(get_stylesheet_directory() . '/style.css') // versión dinámica
    );

    // 3️⃣ (Opcional) CSS adicionales
    // wp_enqueue_style(
    //     'mi-tema-custom', 
    //     get_template_directory_uri() . '/css/estilos-v1.css',
    //     array('mi-tema-style'),
    //     filemtime(get_template_directory() . '/css/estilos-v1.css')
    // );
}
add_action('wp_enqueue_scripts', 'mi_tema_enqueue_styles');




// Registrar .js
function mi_tema_enqueue_scripts() {
    // JS principal (ejemplo en carpeta /js/)
    wp_enqueue_script(
        'mi-tema-custom', 
        get_template_directory_uri() . '/js/ssmf.js',
        array('jquery'), // Dependencias (puedes quitar 'jquery' si no lo usas)
        filemtime(get_template_directory() . '/js/ssmf.js'), // versión dinámica para cache-busting
        true // true = en footer
    );
}
add_action('wp_enqueue_scripts', 'mi_tema_enqueue_scripts');




// // Permitir SVG en la librería de medios
// function permitir_svg_subidas($mimes) {
//     $mimes['svg'] = 'image/svg+xml';
//     return $mimes;
// }
// add_filter('upload_mimes', 'permitir_svg_subidas');

// // Mostrar vista previa correcta en la librería
// function fix_mime_type_svg($data, $file, $filename, $mimes) {
//     $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
//     if ($ext === 'svg') {
//         $data['type'] = 'image/svg+xml';
//         $data['ext']  = 'svg';
//     }
//     return $data;
// }
// add_filter('wp_check_filetype_and_ext', 'fix_mime_type_svg', 10, 4);



// // === CPT Ponentes ===
// function cpt_ponentes() {
//     register_post_type('ponente', array(
//         'labels' => array(
//             'name' => 'Ponentes',
//             'singular_name' => 'Ponente',
//             'add_new_item' => 'Añadir nuevo ponente',
//             'edit_item' => 'Editar ponente'
//         ),
//         'public' => true,
//        // 'show_in_menu' => 'menu_conferencias', 
//         'menu_icon' => 'dashicons-businessperson',
// 		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
//         'has_archive' => true,
//         'rewrite' => array('slug' => 'ponentes'),
//     ));
// }
// add_action('init', 'cpt_ponentes');


// CPT Localizaciones
function cpt_localizaciones() {
    register_post_type('localizacion', array(
        'labels' => array(
            'name'          => 'Localizaciones',
            'singular_name' => 'Localizacion',
            'add_new_item'  => 'Añadir nueva localización',
            'edit_item'     => 'Editar localización'
        ),
        'public'      => true,
        'menu_icon'   => 'dashicons-location-alt',
        'supports'    => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite'     => array('slug' => 'localizaciones'),
        //'show_in_rest' => true // para Gutenberg y API REST
    ));
}
add_action('init', 'cpt_localizaciones');


// === CPT Personas ===
function cpt_personas() {
    register_post_type('persona', array(
        'labels' => array(
            'name' => 'Personas/Ponentes/Diseñadores/Premiados ',
            'singular_name' => 'Persona',
            'add_new_item' => 'Añadir nueva persona',
            'edit_item' => 'Editar persona'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-businessperson',
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        //'supports' => array('title', 'custom-fields'),
        'has_archive' => false,
        'rewrite' => array('slug' => 'personas'),
    ));
}
add_action('init', 'cpt_personas');


// === CPT ponencias ===
function cpt_ponencias() {
    register_post_type('ponencia', array(
        'labels' => array(
            'name' => 'Ponencias',
            'singular_name' => 'Ponencia',
            'add_new_item' => 'Añadir nueva ponencia',
            'edit_item' => 'Editar ponencia'
        ),
        'public' => true,
        //'show_in_menu' => 'menu_conferencias', 
        'menu_icon' => 'dashicons-microphone',
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'ponencias'),
    ));
}
add_action('init', 'cpt_ponencias');

// === CPT Foros ===
function cpt_foros() {
    register_post_type('foro', array(
        'labels' => array(
            'name' => 'Foros',
            'singular_name' => 'Foro',
            'add_new_item' => 'Añadir nueva foro',
            'edit_item' => 'Editar foro'
        ),
        'public' => true,
        //'show_in_menu' => 'menu_foros', 
        'menu_icon' => 'dashicons-format-chat',
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'has_archive' => true,
        //'rewrite' => array('slug' => 'foros'),
        'rewrite' => array(
            'slug' => 'foroak',
            'with_front' => false
        ),
    ));
}
add_action('init', 'cpt_foros');



// === CPT Participantes de desfile ===
function cpt_participante_desfile() {
    register_post_type('participante', array(
        'labels' => array(
            'name' => 'Participantes desfile',
            'singular_name' => 'Participante',
            'add_new_item' => 'Añadir nuevo participante',
            'edit_item' => 'Editar participante'
        ),
        'public' => true,
        //'menu_icon' => 'dashicons-businessperson',
        'menu_icon' => 'dashicons-groups',        
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        //'supports' => array('title','custom-fields'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'participantes'),
    ));
}
add_action('init', 'cpt_participante_desfile');


// === CPT Desfiles ===
function cpt_desfiles() {
    register_post_type('desfile', array(
        'labels' => array(
            'name' => 'Desfiles',
            'singular_name' => 'Desfile',
            'add_new_item' => 'Añadir nuevo desfile',
            'edit_item' => 'Editar desfile'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-star-filled',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        //'rewrite' => array('slug' => 'desfiles'),
        'rewrite' => array(
            'slug' => 'desfileak',
            'with_front' => false
        ),
    ));
}
add_action('init', 'cpt_desfiles');




// === CPT Participantes de beauty ===
function cpt_participante_beauty() {
    register_post_type('participante_beauty', array(
        'labels' => array(
            'name' => 'Participantes Beauty Days',
            'singular_name' => 'Participante',
            'add_new_item' => 'Añadir nuevo participante',
            'edit_item' => 'Editar participante'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-smiley',
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        //'supports' => array('title','custom-fields'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'participantesbeauty'),
    ));
}
add_action('init', 'cpt_participante_beauty');

// === CPT Beauty Days ===
function cpt_beautydays() {
    register_post_type('beautyday', array(
        'labels' => array(
            'name' => 'Beauty days',
            'singular_name' => 'Beauty day',
            'add_new_item' => 'Añadir nuevo beauty day',
            'edit_item' => 'Editar beauty day'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-palmtree',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'beautydays'),
    ));
}
add_action('init', 'cpt_beautydays');


// === CPT Premios ===
function cpt_premios() {
    register_post_type('premio', array(
        'labels' => array(
            'name' => 'Premios',
            'singular_name' => 'Premio',
            'add_new_item' => 'Añadir nuevo premio',
            'edit_item' => 'Editar premio'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-awards',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'premios'),
    ));
}
add_action('init', 'cpt_premios');


// === CPT Objetivos ===
function cpt_objetivos() {
    register_post_type('objetivo', array(
        'labels' => array(
            'name' => 'Objetivos',
            'singular_name' => 'Objetivo',
            'add_new_item' => 'Añadir nuevo objetivo',
            'edit_item' => 'Editar objetivo'
        ),
        'public' => true,
        'menu_icon' => 'dashicons-yes-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'page-attributes'), // 🔑 "page-attributes" añade menu_order
        'has_archive' => false,
        'rewrite' => array('slug' => 'objetivos'),
        //'show_in_rest' => true,
    ));
}
add_action('init', 'cpt_objetivos');



function mi_tema_scripts() {
    wp_enqueue_script('mi-tema-js', get_template_directory_uri() . '/script.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'mi_tema_scripts');



// ✅ Registrar CPT "Entidad"
add_action('init', function() {
    $labels = array(
        'name'               => 'Entidades',
        'singular_name'      => 'Entidad',
        'menu_name'          => 'Entidades',
        'name_admin_bar'     => 'Entidad',
        'add_new'            => 'Añadir nueva',
        'add_new_item'       => 'Añadir nueva entidad',
        'new_item'           => 'Nueva entidad',
        'edit_item'          => 'Editar entidad',
        'view_item'          => 'Ver entidad',
        'all_items'          => 'Todas las entidades',
        'search_items'       => 'Buscar entidades',
        'not_found'          => 'No se han encontrado entidades.',
        'not_found_in_trash' => 'No hay entidades en la papelera.'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-building',
        'query_var'          => true,
        'rewrite'            => array('slug' => 'entidad'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 25,
        'supports'           => array('title', 'thumbnail'),
        'show_in_rest'       => true, // soporta Gutenberg
    );

    register_post_type('entidad', $args);
});

// ✅ Registrar taxonomía "tipo_entidad" (Impulsor, Colaborador)
add_action('init', function() {
    $labels = array(
        'name'              => 'Tipos de entidad',
        'singular_name'     => 'Tipo de entidad',
        'search_items'      => 'Buscar tipos',
        'all_items'         => 'Todos los tipos',
        'parent_item'       => 'Tipo superior',
        'parent_item_colon' => 'Tipo superior:',
        'edit_item'         => 'Editar tipo',
        'update_item'       => 'Actualizar tipo',
        'add_new_item'      => 'Añadir nuevo tipo',
        'new_item_name'     => 'Nuevo tipo',
        'menu_name'         => 'Tipo de entidad',
    );

    $args = array(
        'hierarchical'      => true, // como categorías
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'tipo-entidad'),
        'show_in_rest'      => true,
    );

    register_taxonomy('tipo_entidad', array('entidad'), $args);
});

// ✅ Crear términos por defecto (Impulsor y Colaborador)
add_action('after_setup_theme', function() {
    if (!term_exists('Impulsor', 'tipo_entidad')) {
        wp_insert_term('Impulsor', 'tipo_entidad');
    }
    if (!term_exists('Colaborador', 'tipo_entidad')) {
        wp_insert_term('Colaborador', 'tipo_entidad');
    }
});




// CPT Bloques globales
function crear_cpt_bloques() {
    $labels = array(
        'name' => 'Bloques',
        'singular_name' => 'Bloque',
        'menu_name' => 'Bloques',
        'name_admin_bar' => 'Bloque',
        'add_new' => 'Añadir Bloque',
        'add_new_item' => 'Añadir nuevo Bloque',
        'new_item' => 'Nuevo Bloque',
        'edit_item' => 'Editar Bloque',
        'view_item' => 'Ver Bloque',
        'all_items' => 'Todos los Bloques',
        'search_items' => 'Buscar Bloques',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-screenoptions',
        'supports' => array('title'),
        'has_archive' => false,
        'publicly_queryable' => false,
        'show_in_rest' => true,
    );

    register_post_type('bloques', $args);
}
add_action('init', 'crear_cpt_bloques');


//add_image_size('menu-thumb', 116, 87, true); // 116x87 recortada




function cpt_galeria_init() {
    $labels = array(
        'name' => 'Galerías',
        'singular_name' => 'Galería',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => array('title'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'galeria'),
        'show_in_rest' => true,
    );

    register_post_type('galeria', $args);
}
add_action('init', 'cpt_galeria_init');



// // Encolar el js para la galeria de imagenes
// function galeria_enqueue_scripts() {
//     if (is_singular('galeria')) {
//         wp_enqueue_script('galeria-js', get_stylesheet_directory_uri() . '/js/galeria.js', array(), '1.0', true);

//         // Obtener campo ACF (texto con IDs separados por comas)
//         $ids_string = get_field('imagenes_galeria'); 
//         $urls = array();

//         if ($ids_string) {
//             $ids = array_map('trim', explode(',', $ids_string));
//             foreach ($ids as $id) {
//                 $url = wp_get_attachment_image_url($id, 'large'); // puedes usar 'full'
//                 if ($url) {
//                     $urls[] = $url;
//                 }
//             }
//         }

//         wp_localize_script('galeria-js', 'GALERIA_DATA', array(
//             'images' => $urls
//         ));
//     }
// }
// add_action('wp_enqueue_scripts', 'galeria_enqueue_scripts');

function galeria_enqueue_scripts() {
    if (is_singular('galeria')) {
        wp_enqueue_script('galeria-js', get_stylesheet_directory_uri() . '/js/galeria.js', array(), '1.0', true);

        // Obtener imágenes ACF
        $imagenes = get_field('imagenes_galeria');
        $urls = array();

        if ($imagenes) {
            foreach ($imagenes as $img) {
                $urls[] = $img['url']; // full url de la imagen
            }
        }

        wp_localize_script('galeria-js', 'GALERIA_DATA', array(
            'images' => $urls
        ));
    }
}
add_action('wp_enqueue_scripts', 'galeria_enqueue_scripts');



// CPT Noticias
function cpt_noticias() {
    register_post_type('noticia', array(
        'labels' => array(
            'name'          => 'Noticias',
            'singular_name' => 'Noticia',
            'add_new_item'  => 'Añadir nueva noticia',
            'edit_item'     => 'Editar noticia',
            'all_items'     => 'Todas las noticias',
            'view_item'     => 'Ver noticia',
            'search_items'  => 'Buscar noticias',
            'not_found'     => 'No se han encontrado noticias',
            'not_found_in_trash' => 'No hay noticias en la papelera'
        ),
        'public'      => true,
        'menu_icon'   => 'dashicons-media-text',
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive' => true,
        //'rewrite'     => array('slug' => 'noticias'),
        'rewrite' => array(
            'slug' => 'berriak',
            'with_front' => false
        )
        //'show_in_rest' => true // Editor de bloques y API REST
    ));
}
add_action('init', 'cpt_noticias');


/// PARA la página de NOTICIAS 
// Crear página de opciones en el admin
function noticias_options_page() {
    add_menu_page(
        'Ajustes Noticias',      // Título página
        'Noticias Config',              // Menú
        //'manage_options',        // solo lo ve Admin
        'edit_pages',            // ahora lo ven Admin + Editor
        'noticias-settings',     // Slug
        'noticias_options_html', // Callback
        'dashicons-media-text',  // Icono
        100                      // Posición
    );
}
add_action('admin_menu', 'noticias_options_page');

function noticias_settings_init() {
    register_setting('noticias_options_group', 'noticias_por_pagina', array(
        'type' => 'integer',
        'sanitize_callback' => 'absint',
        'default' => 6,
    ));

    add_settings_section(
        'noticias_section',
        '',
        '__return_false',
        'noticias-settings'
    );

    add_settings_field(
        'noticias_por_pagina',
        'Número de noticias por página',
        'noticias_por_pagina_field_html',
        'noticias-settings',
        'noticias_section'
    );
}
add_action('admin_init', 'noticias_settings_init');

// Campo input
function noticias_por_pagina_field_html() {
    $value = get_option('noticias_por_pagina', 6);
    echo '<input type="number" name="noticias_por_pagina" value="' . esc_attr($value) . '" min="1" style="width:60px;">';
}

// HTML de la página de opciones
function noticias_options_html() { ?>
    <div class="wrap">
        <h1>Ajustes de Noticias</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('noticias_options_group');
            do_settings_sections('noticias-settings');
            submit_button();
            ?>
        </form>
    </div>
<?php }









// //Para que desaparezca el editor de bloques Gutenberg y el clasico siempre que uses la plantilla que-es.php
// add_action('admin_init', function() {
//     $screen = get_current_screen();
//     if ( $screen->id === 'page' ) {
//         $post_id = $_GET['post'] ?? $_POST['post_ID'] ?? false;
//         if (!$post_id) return;

//         $template = get_page_template_slug($post_id);
//         if ($template === 'que-es.php') {
//             remove_post_type_support('page', 'editor');
//         }
//     }
// });

// Hacemos que desaparezca el editor de bloques Gutenmber y el clásico de todas las páginas
add_action('init', function() {
    remove_post_type_support('page', 'editor');
});

// add_action('admin_init', function() {
//     // Obtén el ID de la página "Qué es"
//     $page = get_page_by_path('que-es'); // slug de la página
//     if ($page) {
//         remove_post_type_support('page', 'editor');
//     }
//     $page = get_page_by_path('premios'); // slug de la página
//     if ($page) {
//         remove_post_type_support('page', 'editor');
//     }
// });

function ssmf_register_taxonomy_temporada() {
    register_taxonomy(
        'temporada',
        ['desfile', 'foro', 'localizacion', 'beautyday', 'premio'], // CPT donde aplicará
        [
            'labels' => [
                'name'          => 'Temporadas',
                'singular_name' => 'Temporada',
                'search_items'  => 'Buscar temporadas',
                'all_items'     => 'Todas las temporadas',
                'edit_item'     => 'Editar temporada',
                'update_item'   => 'Actualizar temporada',
                'add_new_item'  => 'Añadir nueva temporada',
                'new_item_name' => 'Nueva temporada',
                'menu_name'     => 'Temporadas',
            ],
            'hierarchical' => true, // funciona como categorías
            'public'       => true,
            'show_ui'      => true,
            'show_admin_column' => true,
            'rewrite'      => ['slug' => 'temporada'],
        ]
    );
}
add_action('init', 'ssmf_register_taxonomy_temporada');



// Walker personalizado para el menú principal
class Mi_Menu_Walker_Imagenes extends Walker_Nav_Menu {

    // Submenú
    function start_lvl(&$output, $depth = 0, $args = array()) {
        $indent = str_repeat("\t", $depth);

        $submenu_class = 'submenu';
        if ($depth === 0 && isset($args->has_children_title)) {
            $title_upper = strtoupper($args->has_children_title);
            if ($title_upper === 'DESFILES') {
                $submenu_class .= ' submenu--desfiles';
            } elseif ($title_upper === 'foros') {
                $submenu_class .= ' submenu--foros';
            }
        }

        $output .= "\n$indent<ul class=\"$submenu_class\">\n";

        if ($depth === 0 && isset($args->has_children_title)) {
            $output .= "$indent<p>" . esc_html(strtoupper($args->has_children_title)) . "</p>\n";
        }
    }

    // Cada item
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        if ($has_children) $classes[] = 'has-sub';

        $class_names = join(' ', array_filter($classes));
        $class_names = ' class="' . esc_attr($class_names) . '"';

        $output .= $indent . '<li' . $class_names . '>';

        $atts = array(
            'title'  => !empty($item->attr_title) ? $item->attr_title : '',
            'target' => !empty($item->target) ? $item->target : '',
            'rel'    => !empty($item->xfn) ? $item->xfn : '',
            'href'   => !empty($item->url) ? $item->url : '',
        );

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);
        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value       = esc_attr($value);
                $attributes .= " $attr=\"$value\"";
            }
        }

        $title = apply_filters('the_title', $item->title, $item->ID);

        // Guardar título del item si tiene hijos
        if ($has_children) {
            $args->has_children_title = $title;
        }

        // **Insertar imagen de CPT si existe**
        $img_html = '';
        if ($depth > 0) { // solo hijos de primer nivel
            $post = get_post($item->object_id);
            if ($post && has_post_thumbnail($post->ID)) {
                $img_html = '<figure>'.get_the_post_thumbnail($post->ID, 'thumb').'</figure>';
            }
        }

        $item_output  = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $img_html;
        $item_output .=  $title;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

}

//registrar una página de opciones en el menú de WP, y guardar allí la temporada activa con un select.
// Crear página de opciones en el admin
// function ssmf_add_admin_page() {
//     add_menu_page(
//         'Configuración SSMF',
//         'SSMF Config',
//         //'manage_options', //solo lo ve Admin
//         'edit_pages', // ahora lo ven Admin + Editor
//         'ssmf-config',
//         'ssmf_render_admin_page',
//         'dashicons-calendar-alt',
//         20
//     );
// }
// add_action('admin_menu', 'ssmf_add_admin_page');

function ssmf_add_admin_page() {

    add_menu_page(
        'Configuración SSMF',
        'SSMF Config',
        'read', // visible para todos los que puedan leer
        'ssmf-config',
        'ssmf_render_admin_page',
        'dashicons-calendar-alt',
        20
    );

}
add_action('admin_menu', 'ssmf_add_admin_page');

function ssmf_render_admin_page() {

    echo '<div class="wrap"><h1>Configuración de SSMF</h1>';

    /*
    =====================================================
    TEMPORADA (solo Admin + Editor)
    =====================================================
    */
    if (current_user_can('edit_pages')) {

        if (isset($_POST['ssmf_temporada'])) {
            update_option('ssmf_temporada_activa', sanitize_text_field($_POST['ssmf_temporada']));
            echo '<div class="updated"><p>Configuración guardada.</p></div>';
        }

        $temporada = get_option('ssmf_temporada_activa', 'primavera');
        ?>

        <h2>Temporada activa</h2>
        <form method="post">
            <select name="ssmf_temporada">
                <option value="primavera" <?php selected($temporada, 'primavera'); ?>>Primavera</option>
                <option value="otonio" <?php selected($temporada, 'otonio'); ?>>Otoño</option>
            </select>
            <?php submit_button('Guardar temporada'); ?>
        </form>

        <hr>

        <?php
    }

    /*
    =====================================================
    DIRECTO (Admin + Editor + Operador Directo)
    =====================================================
    */
    if (current_user_can('edit_ssmf_directo') || current_user_can('edit_pages')) {

        if (isset($_POST['ssmf_directo'])) {
            update_option('ssmf_directo_activa', sanitize_text_field($_POST['ssmf_directo']));
            echo '<div class="updated"><p>Configuración del directo guardada.</p></div>';
        }

        $directo = get_option('ssmf_directo_activa', 'oculto');
        ?>

        <h2>Configuración del Directo</h2>
        <form method="post">
            <select name="ssmf_directo">
                <option value="oculto" <?php selected($directo, 'oculto'); ?>>Oculto</option>
                <option value="visible" <?php selected($directo, 'visible'); ?>>Visible</option>
            </select>
            <?php submit_button('Guardar directo'); ?>
        </form>

        <?php
    }

    echo '</div>';
}


function ssmf_ocultar_menus_para_directo() {

        if (is_super_admin()) return;

        $user = wp_get_current_user();

        if (in_array('operador_directo', (array) $user->roles)) {

            remove_menu_page('index.php');
            remove_menu_page('edit.php');
            remove_menu_page('upload.php');
            remove_menu_page('edit.php?post_type=page');
            remove_menu_page('edit-comments.php');
            remove_menu_page('themes.php');
            remove_menu_page('plugins.php');
            remove_menu_page('users.php');
            remove_menu_page('tools.php');
            remove_menu_page('options-general.php');

        }

}
add_action('admin_menu', 'ssmf_ocultar_menus_para_directo', 999);




/// PARA la página de noticias 


// // Número de noticias por página (ajusta si quieres)
// if ( ! defined( 'NOTICIAS_POR_PAGINA' ) ) {
//     define( 'NOTICIAS_POR_PAGINA', 4 );
// }

/**
 * Devuelve el número de noticias por página desde la opción del admin.
 * Si no está definida, usa 6 como valor por defecto.
 */
function get_noticias_por_pagina() {
    return (int) get_option('noticias_por_pagina', 6);
}




/**
 * Forzar posts_per_page en el archive del CPT 'noticia'
 */
function mi_pre_get_posts_noticias( $query ) {
    if ( ! is_admin() && $query->is_main_query() && is_post_type_archive( 'noticia' ) ) {
        //$noticias_por_pagina = get_option('noticias_por_pagina', 6);
        //$query->set( 'posts_per_page', NOTICIAS_POR_PAGINA );
        //$query->set('posts_per_page', $noticias_por_pagina);
        $query->set('posts_per_page', get_noticias_por_pagina());
        //var_dump($noticias_por_pagina); exit;
    }
}
add_action( 'pre_get_posts', 'mi_pre_get_posts_noticias' );

/**
 * AJAX: cargar más noticias (devuelve el HTML de los items)
 */
function ajax_cargar_mas_noticias() {
    // Ver seguridad si quieres (nonce), aquí ejemplo simple
    $page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 2;
    if ( $page < 1 ) $page = 2;

    $args = array(
        'post_type'      => 'noticia',
        //'posts_per_page' => NOTICIAS_POR_PAGINA,
        //'posts_per_page' => $noticias_por_pagina,
        'posts_per_page' => get_noticias_por_pagina(),
        'paged'          => $page,
    );

    $q = new WP_Query( $args );

    if ( $q->have_posts() ) {
        while ( $q->have_posts() ) {
            $q->the_post(); ?>
            <article class="noticia-item">
                <figure>
                    <a href="<?php the_permalink(); ?>">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium' ); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/placeholder.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" />
                        <?php endif; ?>

                        <figcaption>
                            <p><?php the_title(); ?></p>
                        </figcaption>
                    </a>
                </figure>
            </article>
            <?php
        }
    }
    wp_reset_postdata();

    wp_die(); // termina correctamente
}
add_action( 'wp_ajax_cargar_mas_noticias', 'ajax_cargar_mas_noticias' );
add_action( 'wp_ajax_nopriv_cargar_mas_noticias', 'ajax_cargar_mas_noticias' );

/**
 * Encolar JS para AJAX (crea js/ajax-noticias.js en tu tema hijo)
 */
function enqueue_ajax_noticias_script() {
    wp_enqueue_script(
        'ajax-noticias',
        get_stylesheet_directory_uri() . '/js/ajax-noticias.js',
        array( 'jquery' ),
        '1.0',
        true
    );

    wp_localize_script( 'ajax-noticias', 'ajaxNoticias', array(
        'ajaxurl'             => admin_url( 'admin-ajax.php' ),
        //'posts_per_page'      => NOTICIAS_POR_PAGINA,
        //'posts_per_page'      => $noticias_por_pagina,
        'posts_per_page'      => get_noticias_por_pagina(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'enqueue_ajax_noticias_script' );


// Encolar el js para el modulo galeria imagenes de la home
function galeria_home_scripts() {
    if ( is_front_page() ) {
        wp_enqueue_script(
            'galeria-home-js',
            get_stylesheet_directory_uri() . '/js/galeria-home.js',
            array(),
            '1.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'galeria_home_scripts');





// SEO metas title y description
// Generar <title> dinámico
function mi_tema_title_personalizado($title) {
    if (is_singular()) {
        global $post;

        if (function_exists('get_field')) {
            $acf_title = get_field('meta_title', $post->ID);
            if (!empty($acf_title)) {
                return $acf_title; // usar ACF si existe
            }
        }

        // Fallback: título del post + nombre del sitio
        return get_the_title($post->ID) . ' | ' . get_bloginfo('name');
    }

    // Home / archive / resto
    if (is_front_page() || is_home()) {
        return get_bloginfo('name') . ' - Festival de Moda';
    }

    return $title;
}
add_filter('pre_get_document_title', 'mi_tema_title_personalizado');

// Generar <meta name="description">
function mi_tema_meta_description() {
    if (is_singular()) {
        global $post;

        $description = '';

        if (function_exists('get_field')) {
            $acf_desc = get_field('meta_description', $post->ID);
            if (!empty($acf_desc)) {
                $description = $acf_desc;
            }
        }

        if (empty($description)) {
            if (has_excerpt($post->ID)) {
                $description = get_the_excerpt($post->ID);
            } else {
                $content = wp_strip_all_tags($post->post_content);
                $description = mb_substr($content, 0, 155);
            }
        }

        $description = trim(preg_replace('/\s+/', ' ', $description));
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    }

    // // Opcional: home
    // if (is_front_page() || is_home()) {
    //     echo '<meta name="description" content="Festival de Moda en San Sebastián - toda la agenda de desfiles y jornadas">' . "\n";
    // }
}
add_action('wp_head', 'mi_tema_meta_description', 5);


function ocultar_menu_comentarios() {
    remove_menu_page('edit-comments.php');
}
add_action('admin_menu', 'ocultar_menu_comentarios');


//Añadir rol operador directo 
function ssmf_crear_rol_directo() {

    add_role(
        'operador_directo',
        'Operador Directo',
        array(
            'read' => true,
            'edit_ssmf_directo' => true
        )
    );

}
add_action('init', 'ssmf_crear_rol_directo');


//Redirige a la pag de configuración directo al rol operador directo
function ssmf_login_redirect($redirect_to, $request, $user) {

    if (isset($user->roles) && in_array('operador_directo', $user->roles)) {
        return admin_url('admin.php?page=ssmf-config');
    }

    return $redirect_to;
}
add_filter('login_redirect', 'ssmf_login_redirect', 10, 3);

//Se añade una option page para añadir los campos SEO meta title y meta description a archive-noticias.php 
if (function_exists('acf_add_options_page')) {

    acf_add_options_page(array(
        'page_title' => 'SEO Archive noticias',
        'menu_title' => 'SEO Archive noticias',
        'menu_slug'  => 'seo-archive',
        'capability' => 'edit_pages',
        'redirect'   => false
    ));

}

//Añadir title a la pagina archive-noticia
function ssmf_custom_archive_title($title) {

    if (is_post_type_archive('noticia')) {
        
        // ACF (opción)                    
        $custom = get_field('meta_title', 'option');

        if ($custom) {
            return $custom;
        }
        // fallback si no hay ACF
        return 'Berriak | San Sebastian Moda Festival';
    }

    return $title;
}
add_filter('pre_get_document_title', 'ssmf_custom_archive_title');

//Añadir meta description a la pagina archive-noticia
function ssmf_meta_description_archives() {

    if (is_post_type_archive('noticia')) {

        $desc = get_field('meta_description', 'option');

        if ($desc) {
            echo '<meta name="description" content="' . esc_attr($desc) . '">';
        } else {
            echo '<meta name="description" content="San Sebastian Moda Festivaleko azken albisteak eta eguneroko guztia.">'. "\n";
        }
    }

}
add_action('wp_head', 'ssmf_meta_description_archives', 5);