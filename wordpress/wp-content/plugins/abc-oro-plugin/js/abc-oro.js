function validateCardNumber(number) {
    var regex = new RegExp("^[0-9]{16}$");
    //if (!regex.test(number))
        // return false;

    return regex.test(number);
    //return luhnCheck(number);
}

function luhnCheck(val) {
    var sum = 0;
    for (var i = 0; i < val.length; i++) {
        var intVal = parseInt(val.substr(i, 1));
        if (i % 2 == 0) {
            intVal *= 2;
            if (intVal > 9) {
                intVal = 1 + (intVal % 10);
            }
        }
        sum += intVal;
    }
    return (sum % 10) == 0;
}

jQuery(document).ready( function(){

	var isMobile = false; //initiate as false
	// device detection
	if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
	    || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) isMobile = true;

	if( isMobile ){

	  	jQuery('.menu-mobile-effect, .mobile-menu-container a').click(function (e) {
	  		//e.stopPropagation();
	  		jQuery('#masthead').css('top', ( (-1) * document.getElementById('masthead').getBoundingClientRect().top ) );
	   	});

	   	jQuery('body.home a[name]').css({'position' : 'relative', 'top' : '-80px', 'display': 'block'});
	  	
	}

	jQuery('body.home a[href*="#"]').on("click", function( event ){
		event.preventDefault();
		var place = jQuery(this).attr('href').replace('#','').replace('/','');
		if( !isMobile ){
			jQuery('body.home').scrollTop( ( jQuery('a[name="' + place + '"]').offset().top - 60 ) );
		}else{
			jQuery('a[name="' + place + '"]')[0].scrollIntoView(true);
		}
	});

	jQuery( 'body.home a.post-image' ).on("click", function( e ){
		e.preventDefault();
		return false;
	});

	
	if( jQuery('form.wpcf7-form').length > 0 ){
		jQuery('form.wpcf7-form label').on("click", function(){
			jQuery(this).hide();
			jQuery(this).siblings().children('input, textarea').focus();
		});
	}

	if( jQuery('#form-home-tabs').length > 0 ){
		jQuery('.tabs .tab', '#form-home-tabs').on("click", function( i ){
			jQuery('.formulario').removeClass('selected');
			jQuery('.tabs .tab', '#form-home-tabs').removeClass('selected')
			jQuery( '#' + jQuery( this ).attr('rel') ).addClass('selected');
			jQuery( this ).addClass('selected');
		});
	}

	var _formactivo = '';

	if( jQuery('#formularioAlta').length > 0 ){

		if( window.location.href.toUpperCase().indexOf("SEVILLA")  == -1 ){
			jQuery('input[name="pCompraDiarioSevilla"]').parent().parent().remove();
			jQuery('input[name="pCompraCorreoAndalucia"]').parent().parent().remove();
			jQuery('#formularioAlta_origen').val(101);
			jQuery('#formularioActivacionTarjeta_origen').val(1);
		}else{
			jQuery('#formularioAlta_origen').val(102);
			jQuery('#formularioActivacionTarjeta_origen').val(3);
		}
		
		jQuery('input, select', '.formulario form').siblings('label').css('display', 'inline-block');

		jQuery('label', '.formulario form').on('click', function() {
			jQuery(this).siblings('input, select').focus();
		});

		jQuery('input, select', '.formulario form').on('keyup keypress blur change', function() {

		  	if( jQuery(this).val() == '' ){
				jQuery(this).siblings('label').css('display', 'inline-block');
		  	}else{
				jQuery(this).siblings('label').css('display', 'none');
		  	}

		});

		jQuery('input[name="pTelefonoMovil"]').attr('maxlength','9');

		jQuery('.button_lanza_form').on("click", function(){

			var message = '';

			var _form = '#' + jQuery(this).parent().parent().parent('form').attr('id');
			//console.log( _form );
			_formactivo = _form

			var url = jQuery( _form ).attr('action');

			var cuantos = 0;

			jQuery('input, select', _form  ).each( function(){
				var attr = jQuery(this).attr('required');
				if (typeof attr !== typeof undefined && attr !== false) {
					if( jQuery(this).val() == "" ){
						jQuery(this).addClass('error');

						var $next_label = jQuery(this).siblings('label').clone(false);
						$next_label.children().remove();

						message+= $next_label.text().trim() + " es obligatorio\n";
						cuantos++;
					}else{
						jQuery(this).removeClass('error');
					}
				}
			});

			var patronTel = /^[9|6]{1}([\d]{2}[-]*){3}[\d]{2}$/;
         	
         	if( jQuery('input[name="pTelefonoMovil"]', _form  ).length > 0 ){
	         	if( jQuery('input[name="pTelefonoMovil"]', _form  )[0].hasAttribute("required") 
	         		&& !patronTel.test( jQuery('input[name="pTelefonoMovil"]', _form  ).val() ) ){
					jQuery('input[name="pTelefonoMovil"]', _form  ).addClass('error');
					message+= "El teléfono introducido no es correcto\n";
					cuantos++;
	         	}
         	}

         	var pnumero = jQuery('input[name="pNumero"]', _form  ).val();
         	if( pnumero != '' && isNaN( parseInt( pnumero ) ) && jQuery('input[name="pNumero"]')[0].hasAttribute("required") ){
         		cuantos++;
         		jQuery('input[name="pNumero"]', _form  ).addClass('error');
				message+= "El número de la vía no es correcto\n";
         	}else{
         		jQuery('input[name="pNumero"]', _form  ).removeClass('error');
         	}

         	var pcp = jQuery('input[name="pCodigoPostal"]', _form  ).val();
         	if( pcp != '' && ( isNaN( parseInt( pcp ) || pcp.length != 5 ) ) && 
         		jQuery('input[name="pCodigoPostal"]', _form  )[0].hasAttribute("required") ){
         		cuantos++;
         		jQuery('input[name="pCodigoPostal"]', _form  ).addClass('error');
				message+= "El código postal no es correcto\n";
         	}else{
         		jQuery('input[name="pCodigoPostal"]', _form  ).removeClass('error');
         	}

         	var pMiembrosHogar = jQuery('input[name="pMiembrosHogar"]', _form ).val();
         	if( pMiembrosHogar != '' && isNaN( parseInt( pMiembrosHogar ) ) && jQuery('input[name="pMiembrosHogar"]')[0].hasAttribute("required") ){
         		cuantos++;
         		jQuery('input[name="pMiembrosHogar"]', _form ).addClass('error');
				message+= "El número de miembros del hogar no es correcto\n";
         	}else{
         		jQuery('input[name="pMiembrosHogar"]', _form ).removeClass('error');
         	}

         	if( jQuery('input[name="pNumeroTarjeta"]', _form ).length > 0 ){

	         	if( !validateCardNumber( jQuery('input[name="pNumeroTarjeta"]', _form ).val() ) ){
	         		cuantos++;
	         		jQuery('input[name="pNumeroTarjeta"]', _form ).addClass('error');
					message+= "El número de la tarjeta no es válido\n";
	         	}else{
	         		jQuery('input[name="pNumeroTarjeta"]', _form ).removeClass('error');
	         	}

         	}

         	//console.log( _form );

         	/*if( _form == "#formularioActivacionTarjetaTarjeta" ){
         		var opcionales = jQuery('.opcion_junta', _form ).length;
         		var vacios = 0;
         		var llenos = 0;
         		jQuery('.opcion_junta', _form ).removeClass('vacio');
         		jQuery('.opcion_junta', _form ).removeClass('lleno');
         		jQuery('.opcion_junta', _form ).removeClass('error');
         		jQuery('.opcion_junta', _form ).each( function( i ){
         			if( jQuery(this).val().trim() == "" ){
         				vacios++;
         				jQuery(this).addClass('vacio');
         			}else{
         				llenos++;
         				jQuery(this).addClass('lleno');
         			}
         		});
         		if( opcionales != vacios && vacios != 0 ){
	         		cuantos++;
	         		jQuery('.vacio', _form ).addClass('error');
					message+= "Se deben rellenar los datos completos de su dirección si quieres recibir novedades u obsequios \n";
         		}
         	}*/

         	var anyo = jQuery('.pFechaNacimientoAAAA', _form ).val();
         	var mes = jQuery('.pFechaNacimientoMM', _form ).val();
         	var dia = jQuery('.pFechaNacimientoDD', _form ).val();

         	jQuery('.pFechaNacimientoAAAA', _form ).removeClass('error');
         	jQuery('.pFechaNacimientoMM', _form ).removeClass('error');
         	jQuery('.pFechaNacimientoDD', _form ).removeClass('error');

         	var cuantos_fecha = 0;
         	var fecha_insertada = anyo + mes + dia;
         	if( fecha_insertada.trim() != "" ){

	         	if( anyo.length != 4 || isNaN( parseInt( anyo ) ) || parseInt( anyo ) < 1900 ){
	         		cuantos++;
	         		cuantos_fecha++;
	         		jQuery('#pFechaNacimiento_AAAA').addClass('error');
	         		if( parseInt( anyo ) > 1900 ){
	         			message+= "El año de nacimiento debe tener 4 cifras, ej: 1985\n";
	         		}else{
	         			message+= "El año de nacimiento debe ser mayor de 1900 \n";
	         		}
	         	}else{

	         		var mes_value = parseInt( mes );
	         		var dia_value = parseInt( dia );

	         		if( isNaN( mes_value ) || mes_value < 1 || mes_value > 12 ){
	         			cuantos++;
	         			cuantos_fecha++;
	         			message+= "El mes de nacimiento no es correcto, ej: 10\n";
		         		jQuery('.pFechaNacimiento_MM', _form ).addClass('error');
	         		}

	         		if( isNaN( dia_value ) || dia_value < 1 || dia_value > 31 ){
	         			cuantos++;
	         			cuantos_fecha++;
	         			message+= "El mes de nacimiento no es correcto, ej: 15\n";
	         			jQuery('.pFechaNacimientoMM', _form ).addClass('error');
					}

					if(cuantos_fecha > 0){

			         	valor = new Date(anyo , mes, dia);
			         	 
			         	if( isNaN(valor) ) {
			         		cuantos++;
	         				message+= "La fecha introducida no es correcta\n";
			         		jQuery('.pFechaNacimientoAAAA', _form ).addClass('error');
			         		jQuery('.pFechaNacimientoMM'  , _form ).addClass('error');
			         		jQuery('.pFechaNacimientoDD'  , _form ).addClass('error');
			         	}
						
					}
	         		
	         	}

         	}
         	
         	if( message.trim() != ""){
         		alert(message);
         	}

			if( cuantos == 0){
				var jqxhr = jQuery.get( url, jQuery( _form ).serialize(),  function( data ) {
					//Si fuera necesario 
				}).done(function( data ) {
					//console.log( data );
					//console.log( data.indexOf( "ERROR" ) );
					if( data.indexOf( "ERROR" ) == -1 ) {
						//nombres.split(expresionRegular);
						var datos_ok = data.split("||");
						jQuery("#promoABC_idUsuario").val( datos_ok[1] );
						jQuery( _form +', .non-loaded').fadeOut( "slow", function(){
							// Si la url contiene "Sevilla" NO me cargo los dos últimos
							jQuery( _form + '_todook').fadeIn("slow");
							jQuery('#formEncuestaContainer').slideDown();
						});
						jQuery.get( '/wp-content/plugins/abc-mail-copy-plugin/main.php', jQuery( _form ).serialize() );
					}else{
				    	alert( data );
					}
					jQuery( this ).prop( "disabled", false );
				}).fail(function( data ) {
				    //alert( "Ha ocurrido un error procesando su solicitud" );
				});
			}

		});

	}

	if( jQuery('#formularioAltaEncuesta').length > 0 ){

		jQuery('.helper_checkboxes').prepend('<i class="close">x</i>');

		jQuery('.helper_checkboxes .close', '#formularioAltaEncuesta').on('click', function(){
			//console.log('entra');
			jQuery(this).parent().siblings('.helper_select').toggleClass('opened');
		});

		jQuery('.helper_select', '#formularioAltaEncuesta').click( function(){
			jQuery(this).toggleClass('opened');
		});

		jQuery('input.helper_check_all_days').on("change", function(){
			if( jQuery(this).prop('checked') == true ){
				jQuery(this).parent().parent().find('.day_check').prop( 'checked', true );
			}
		});
		
		jQuery('input.day_check').on("change", function(){
			if( jQuery(this).prop('checked') == false ){
				jQuery(this).parent().parent().find('.helper_check_all_days').prop( 'checked', false );
			}

		});

		jQuery('#stepEncuesta').on('click', function(){
			//jQuery( this ).prop( "disabled", true );
			
			var _form = '';
			//_form = _form + '&' + jQuery(this).attr('name') + '=' + jQuery(this).val();


			jQuery('input.resumen', '#formularioAltaEncuesta').each( function( i ){
				var _value = '';
				jQuery('.helper_checkboxes[rel="' + jQuery(this).attr('name') + '"] .helper_check').each( function( j ){
					_value += ( jQuery(this).is( ":checked" ) )?'1':'0';
				});
				jQuery(this).val(_value);
				_form = _form + '&' + jQuery(this).attr('name') + '=' + jQuery(this).val();

			});

			_form = _form + '&' + jQuery('#promoABC_idUsuario').attr('name') + '=' + jQuery('#promoABC_idUsuario').val();
			_form = _form + '&' + jQuery('input[name="pNombreOtro"]').attr('name') + '=' + jQuery('input[name="pNombreOtro"]').val();

			console.log( _form );

			var url = jQuery('#formularioAltaEncuesta').attr('action');

			var _templateok = '<div class="form_data row centered" id="' + _formactivo.replace('#','') + 'todook" style="display: block;">' +
					'<div class="col-md-12 centered">' +
						'<img src="/wp-content/uploads/sites/2/2016/02/tarjeta_ok.png">' +
						'<p><strong>¡Muchas gracias!</strong></p>' +
						'<p><br><br>Sus datos han sido enviados correctamente.</p>' +
					'</div>' +
				'</div>';

			console.log( _form );

			var jqxhr = jQuery.get( url, _form ,  function() {
				//Si fuera necesario
			}).done(function() {
				jQuery('#formularioAltaEncuesta').fadeOut( "slow", function(){
					jQuery( _formactivo + '_todook').html( _templateok );
				});
				jQuery.get( '/wp-content/plugins/abc-mail-copy-plugin/main.php', _form );
			}).fail(function() {}).always(function() {});

		});
		
	}

	jQuery('.preguntas-frecuentes-widget ul li h2').on("click", function(){
		jQuery(this).parent().toggleClass('opened');
	});

	jQuery('input, select, textarea', '.wpcf7-form').on('keyup keypress blur change', function() {
	  	if( jQuery(this).val() == '' ){
			jQuery(this).parent().siblings('label').css('display', 'inline-block');
	  	}else{
			jQuery(this).parent().siblings('label').css('display', 'none');
	  	}
	});

});