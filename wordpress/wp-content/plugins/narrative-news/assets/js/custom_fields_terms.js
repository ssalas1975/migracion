jQuery(document).ready(function ($) {
  $('.custom_media_item_upload').on("click", function() {
    // var send_attachment_bkp = wp.media.editor.send.attachment;
     var button = $(this);

    // wp.media.editor.send.attachment = function(props, attachment) {
    //     console.log(attachment);
    //   $(button).next().val(attachment.id);
    //   $(button).next().next().attr('src', attachment.url);
    //   $(button).next().next().show();
    //   $(button).next().next().next().show();

    //    wp.media.editor.send.attachment = send_attachment_bkp;
    // }
    // wp.media.editor.open(button);

    // return false;


      // Create the media frame.
      file_frame = wp.media.frames.file_frame = wp.media({
          title: 'Select a image to upload',
          button: {
              text: 'Use this image',
          },
          multiple: false	// Set to true to allow multiple files to be selected
      });

      // When an image is selected, run a callback.
      file_frame.on('select', function () {
          // We set multiple to false so only get one image from the uploader
          attachment = file_frame.state().get('selection').first().toJSON();
          //console.log(attachment);
          $('#category-image-id').val(attachment.id);
          $('#category-image-src').attr('src', attachment.url);
          $('#category-image-src').show();
          //$(button).next().next().attr('src', attachment.url);
        //   $(button).next().next().show();
        $(button).next().next().next().show();
      });

      // Finally, open the modal
      file_frame.open();


  });

  $('.custom_media_item_delete').on("click", function() {
    var button = $(this);

    $(button).hide();
    $(button).prev().attr('src', '');
    $(button).prev().hide();
    $(button).prev().prev().val('');

    return false;
  });
});