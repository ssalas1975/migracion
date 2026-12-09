<?php

function _title_create_metabox()
{
    add_meta_box('_title_metabox', 'SEO Valores', '_title_render_metabox', 'page', 'normal', 'default');
}
add_action('add_meta_boxes', '_title_create_metabox');

function _title_render_metabox()
{
    global $post;
    $titulo = get_post_meta($post->ID, '_title', true);
    $descripcion = get_post_meta($post->ID, '_descripcion', true); ?>

	<table id="newmeta">
		<tbody>
			<tr>
				<td id="newmetaleft" class="left">
					<label for="_title_custom_metabox">Título</label>
				</td>
				<td style="width: 100%">
					<input
						type="text"
						name="_title_custom_metabox"
						id="_title_custom_metabox"
						value="<?php echo esc_attr($titulo); ?>"
						style="width: 90%"
					>
				</td>
			</tr>
		</tbody>
	</table>

	<table id="newmeta">
		<tbody>
			<tr>
				<td id="newmetaleft" class="left">
					<label for="_description_custom_metabox">Descripción</label>
				</td>
				<td>
					<!--textarea id="metavalue" name="metavalue" rows="2" cols="25" style="margin-top: 8px; margin-bottom: 8px; height: 115px;"></textarea-->
					<textarea 
					name="_description_custom_metabox"
					id="_description_custom_metabox" 
					rows="6" 
					cols="50"><?php echo esc_attr($descripcion); ?></textarea>
				</td>
			</tr>
		</tbody>
	</table>

	<?php
    wp_nonce_field('_title_form_metabox_nonce', '_title_form_metabox_process');
}


function _title_save_revisions($post_id)
{
    update_post_meta($post_id, '_title', $_POST['_title_custom_metabox']);
    update_post_meta($post_id, '_descripcion', $_POST['_description_custom_metabox']);
}
add_action('save_post', '_title_save_revisions');

function hook_seo_data()
{
    $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $idPost = url_to_postid($actual_link);

    $titulo = get_post_meta($idPost, '_title', true);
    $descripcion = get_post_meta($idPost, '_descripcion', true);

    global $wp_query;
    $pagename = $wp_query->query_vars['pagename'];
    switch ($pagename) {
            case 'pack-editorial':
                echo '
					<meta name="title" content="Pack Editorial Kiosko y Más ABC"/>
					<meta name="description" content="Disfruta de ABC en Kiosko y Más desde cualquier lugar con tu dispositivo móvil, tablet u ordenador. Descubre las últimas noticias sin límites y con absoluta libertad"/>
				';
                break;
            case 'home':
                echo '
					<meta name="title" content="Kiosko y Más ABC | 10º Aniversario"/>
					<meta name="description" content="Disfruta de ABC en Kiosko y Más desde cualquier lugar con tu dispositivo móvil, tablet u ordenador. Descubre las últimas noticias sin límites y con absoluta libertad"/>
				';
                break;
            case 'regalo':
                echo '
					<meta name="title" content="Regalo | Kiosko y Más ABC"/>
					<meta name="description" content="Ahora además de llevarte tu suscripción digital de ABC, también te puedes llevar de regalo cualquiera de los productos que puedes ver aquí"/>
				';
                break;
            case 'descuento':
                echo '
					<meta name="title" content="Descuento | Kiosko y Más ABC"/>
					<meta name="description" content="Disfruta de grandes descuentos con tu suscripcción digital y descubre la oferta que más se adapta a ti de Kiosko y Más"/>
				';
                break;
        }

    //   echo '
    // 	<meta name="title" content="'.$titulo.'"/>
    // 	<meta name="description" content="'.$descripcion.'"/>
    // ';
}
add_action('wp_head', 'hook_seo_data');


add_filter('pre_get_document_title', function ($title) {
    $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $idPost = url_to_postid($actual_link);
    if (get_post_meta($idPost, '_title', true)) {
        $title = get_post_meta($idPost, '_title', true);
    }
    return $title;
});
