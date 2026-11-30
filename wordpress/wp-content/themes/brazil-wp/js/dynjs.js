jQuery(document).ready(function(){
	jQuery("button.btnSend").click(function(){
	
	var form = jQuery(this).closest('form');
	
	jQuery.ajax({type:'POST', url: 'http://pre-www.elbolardo.com/wp-content/themes/brazil-wp/inc/contactus/contact2.php', data:jQuery(form).serialize(), success: function(response) {
		 
		 if(parseInt(response)>0)
		   {
			 if(jQuery(form).find("#spanMessage").length)
			 jQuery(form).find("#spanMessage").html('<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Bien hecho!</strong> Su mensaje ha sido enviado.</div>');
			 else
			 alert('Su mensaje ha sido enviado.');
		   }
		   else{
			 if(jQuery(form).find("#spanMessage").length)
			 jQuery(form).find("#spanMessage").html('<div class="alert alert-error"><button type="button" class="close" data-dismiss="alert">&times;</button><strong>Error! </strong> Algo anda mal</div>');
			 else
			 alert('Something wrong!');
		   }   
			 
	}});
	});
	});
