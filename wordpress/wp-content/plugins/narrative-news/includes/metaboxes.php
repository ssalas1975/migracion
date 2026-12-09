<?php

if( !defined('ABSPATH') ) exit;

function voc_narrative_news_metaboxes() {
    add_meta_box( 'voc_narrative_news_content', 'Content narrative_news', 'voc_content_narrative_news', 'narrative-new', 'normal', 'high', null );
}

add_action('add_meta_boxes', 'voc_narrative_news_metaboxes');

function voc_content_narrative_news($post) {
	$voc_narrative_news_value = get_post_meta($post->ID, 'voc_narrative_news', true);
	wp_enqueue_media();
?>
	<table class="form-table">
		<tbody>
		<!--tr>
			<th scope="row"><label for="voc_narrative_news_title">Title</label></th>
			<td><input name="voc_narrative_news_title" type="text" id="voc_narrative_news_title" value="" class="regular-text" style="width: 100% !important ;"></td>
		</tr-->
		<tr>
			<th scope="row"><label for="voc_narrative_news_uid">UID</label></th>
			<td><input name="voc_narrative_news_uid" type="text" id="voc_narrative_news_uid" value="<?php echo $voc_narrative_news_value['uid']; ?>" class="regular-text ltr" readonly  style="width: 100% !important ;"></td>
		</tr>
		<tr>
			<th scope="row"><label for="voc_narrative_news_description">Description</label></th>
			<td>
				<textarea name="voc_narrative_news_description" rows="3" cols="50" id="voc_narrative_news_description" class="large-text code"><?php echo trim($voc_narrative_news_value['description']); ?></textarea>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="voc_narrative_news_audio">mp3 audio file</label></th>
			<td>
			<input name="voc_narrative_news_audio" type="text" id="voc_narrative_news_audio" value="<?php echo $voc_narrative_news_value['audio']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			<input name="voc_narrative_news_audio_size" type="hidden" id="voc_narrative_news_audio_size" value="<?php echo $voc_narrative_news_value['audiosize']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			<input name="voc_narrative_news_audio_duration" type="hidden" id="voc_narrative_news_audio_duration" value="<?php echo $voc_narrative_news_value['audioduration']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="voc_narrative_news_video">mp4 video file</label></th>
			<td>
			<input name="voc_narrative_news_video" type="text" id="voc_narrative_news_video" value="<?php echo $voc_narrative_news_value['video']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			<input name="voc_narrative_news_video_size" type="hidden" id="voc_narrative_news_video_size" value="<?php echo $voc_narrative_news_value['videosize']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			<input name="voc_narrative_news_video_duration" type="hidden" id="voc_narrative_news_video_duration" value="<?php echo $voc_narrative_news_value['videoduration']; ?>" class="regular-text ltr" style="width: 100% !important ;">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="voc_narrative_news_redirection">Redirection</label></th>
			<td><input name="voc_narrative_news_redirection" type="url" pattern="https://.*" id="voc_narrative_news_redirection" value="<?php echo $voc_narrative_news_value['redirection']; ?>" class="regular-text ltr" style="width: 100% !important ;"></td>
		</tr>
		</tbody>
	</table>

	<input id="upload_audio_button" type="button" class="button" value="<?php _e( 'Insert content' ); ?>" />
	<input type="submit" name="submit_image_selector" value="Save" class="button-primary">

<?php
}

add_action( 'admin_footer', 'media_selector_print_scripts' );

function media_selector_print_scripts() {

	$my_saved_attachment_post_id = get_option( 'media_selector_attachment_id', 0 );

	?><script type='text/javascript'>

		jQuery( document ).ready( function( $ ) {

			// Uploading files
			var file_frame;
			var wp_media_post_id = wp.media.model.settings.post.id; // Store the old id
			var set_to_post_id = <?php echo $my_saved_attachment_post_id; ?>; // Set this

			jQuery('#upload_audio_button').on('click', function( event ){

				event.preventDefault();

				// If the media frame already exists, reopen it.
				if ( file_frame ) {
					// Set the post ID to what we want
					file_frame.uploader.uploader.param( 'post_id', set_to_post_id );
					// Open frame
					file_frame.open();
					return;
				} else {
					// Set the wp.media post id so the uploader grabs the ID we want when initialised
					wp.media.model.settings.post.id = set_to_post_id;
				}

				// Create the media frame.
				file_frame = wp.media.frames.file_frame = wp.media({
					title: 'Select a image to upload',
					button: {
						text: 'Use this image',
					},
					multiple: false	// Set to true to allow multiple files to be selected
				});

				// When an image is selected, run a callback.
				file_frame.on( 'select', function() {
					// We set multiple to false so only get one image from the uploader
                    attachment = file_frame.state().get('selection').first().toJSON();
                    //console.log(attachment);
                    if( attachment.type === 'audio'){
                        $('#voc_narrative_news_audio').val(attachment.url);
						$('#voc_narrative_news_audio_size').val(attachment.filesizeInBytes);
						$('#voc_narrative_news_audio_duration').val(attachment.fileLength);
                    }else if( attachment.type === 'video') {
                        $('#voc_narrative_news_video').val(attachment.url);
						$('#voc_narrative_news_video_size').val(attachment.filesizeInBytes);
						$('#voc_narrative_news_video_duration').val(attachment.fileLength);
                    }

					// Restore the main post ID
					wp.media.model.settings.post.id = wp_media_post_id;
				});

					// Finally, open the modal
					file_frame.open();
			});

			// Restore the main ID when the add media button is pressed
			 jQuery( 'a.add_media' ).on( 'click', function() {
			 	wp.media.model.settings.post.id = wp_media_post_id;
			 });
		});

	</script><?php

}

function gen_uuid() {
    return sprintf( 'urn:uuid:%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        // 32 bits for "time_low"
        mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),

        // 16 bits for "time_mid"
        mt_rand( 0, 0xffff ),

        // 16 bits for "time_hi_and_version",
        // four most significant bits holds version number 4
        mt_rand( 0, 0x0fff ) | 0x4000,

        // 16 bits, 8 bits for "clk_seq_hi_res",
        // 8 bits for "clk_seq_low",
        // two most significant bits holds zero and one for variant DCE1.1
        mt_rand( 0, 0x3fff ) | 0x8000,

        // 48 bits for "node"
        mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
    );
}


function my_myme_types($mime_types){
    $mime_types['video/mp4'] = 'image/mp4';
    return $mime_types;
}
add_filter('upload_mimes', 'my_myme_types', 1, 1);

function voc_narrative_news_save($post_id, $post, $update) {

	if ( isset( $_POST['submit_image_selector'] ) ){
		$date = $post->post_modified;
		if ( $_POST['voc_narrative_news_uid'] == null )
		{
			$uid = gen_uuid();
		}else{
			$uid = $_POST['voc_narrative_news_uid'];
		}

		$obj = array(
			'uid'           => $uid,
			'description'   => $_POST['voc_narrative_news_description'],
			'audio'         => $_POST['voc_narrative_news_audio'],
			'audiosize'     => $_POST['voc_narrative_news_audio_size'],
			'audioduration' => $_POST['voc_narrative_news_audio_duration'],
			'video'         => $_POST['voc_narrative_news_video'],
			'videosize'     => $_POST['voc_narrative_news_video_size'],
			'videoduration' => $_POST['voc_narrative_news_video_duration'],
			'redirection'   => $_POST['voc_narrative_news_redirection'],
			'modify-date'   => $date
		);

		update_post_meta( $post_id, 'voc_narrative_news', $obj );
	}
}

add_action('save_post', 'voc_narrative_news_save', 10, 3);



