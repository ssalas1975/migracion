
var codigopostal = function(url){
	jQuery('#CodigoP').change(function(){
		jQuery(".optpoblacion").remove();
		var urljson = url+'/js/poblaciones.json';
		jQuery.getJSON( urljson, function( data ) {
			var cp = parseInt(jQuery('#CodigoP').val());
			var data = data[cp];
			jQuery.each(data, function(key, val) {
			  jQuery('#Provincia').val(val[1]);
			  if( Object.keys(data).length == 1 )
				{
					jQuery('#Localidad').html('<option class="optpoblacion" value="'+val[2]+'">'+val[2]+'</option>');
				}else{
					jQuery('#Localidad').append('<option value="">Selecciona....</option><option class="optpoblacion" value="'+val[2]+'">'+val[2]+'</option>');
				}
			});
		});
	});
}



jQuery('.enviarformulario').click(function(){
	
	var numerotarjeta = jQuery('#numero').val();
	console.log(numerotarjeta);
	if(!esNumeroTarjetaValido(numerotarjeta)){
		alert('El nérmo de tarjeta introducido no es válido');
		return false;
	}
	
	var nombre = jQuery('#nombre').val();
	if(!esNombreValido(nombre)){
		alert('El nombre introducido no es válido');
		return false;
	}
	
	var tel = jQuery('#movil').val();
	if(!esTelefonoValido(tel)){
		alert('El teléfono introducido no es válido');
		return false;
	}

	var mail = jQuery('#correoelectronico').val();
	if(!esEmailValido(mail)){
		alert('El correo electrónico no es valido.');
		return false;
	}

	/*var origen = jQuery('#sede').val();
	
	var data = jQuery('#formtarjetaorocallcenter').serialize();

	var fecha = jQuery('#fechadenacimiento').val();
	var res = fecha.split("/");
	var pFechaNacimientoAAAA = res[2];
	var pFechaNacimientoMM = res[1];
	var pFechaNacimientoDD = res[0];
	data += '&pFechaNacimientoDD='+pFechaNacimientoDD+'&pFechaNacimientoMM='+pFechaNacimientoMM+'&pFechaNacimientoAAAA='+pFechaNacimientoAAAA;

	//console.log(data);
	jQuery.ajax({
		url: 'http://abc-oro.renr.es/almacenarAltaExterna.jsp?'+data,
		type: 'POST',
		//data: datos,
		success:function(data) {
			if (data.indexOf("ERROR") >= 0)
			{
				console.log('error');
			}else{
				console.log('ok');
			}
			
			//location.reload();
		},
		error: function(errorThrown){
			console.log(errorThrown);
		}
	});*/
	
});





 function esNombreValido(elem)
 { 
 	var ExpresionAlfanum = /^[A-Za-zÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝÞßàáâãäåæçèé êëìíîïðñòóôõöøùúûüýþÿ]+$/; 
 	if( elem.match(ExpresionAlfanum) )
 	{
 		return true; 
 	}
 	else
 	{ 
 		return false; 
 	} 
 }
 

 
 function esEmailValido(elem)
 { 
	if( elem.length == 0 || elem.length == 3)
	{
		return true;
	}
	else
	{
	 	var ExpresionAlfanum = /[\w-\.]{3,}@([\w-]{2,}\.)*([\w-]{2,}\.)[\w-]{2,4}/;
	 	if( elem.match(ExpresionAlfanum) )
	 	{
	 		return true; 
	 	}
	 	else
	 	{ 
	 		return false; 
	 	}
	}
 }	


 function esTelefonoValido(elem)
 { 
	var ExpresionAlfanum = /^[6|7][0-9]{8}$/;
 	if( elem.match(ExpresionAlfanum) )
 	{
 		return true; 
 	}
 	else
 	{ 
 		return false; 
 	} 
 }	


 function esNumeroTarjetaValido(elem)
 { 
 	var ExpresionAlfanum = /^[0-9]{16}$/; 
 	if( elem.match(ExpresionAlfanum) )
 	{
 		return true; 
 	}
 	else
 	{ 
 		return false; 
 	} 
 }	


 function esCodigoPostalValido(elem)
 { 
	var ExpresionAlfanum = /^[0-9]{5}$/ ;
 	if( elem.match(ExpresionAlfanum) )
 	{
 		return true; 
 	}
 	else
 	{ 
 		return false; 
 	} 
 }	
 
 jQuery(function(jQuery){
              jQuery(".fechanacimiento").datepicker({
            changeMonth: true,
            changeYear: true,
  dateFormat: 'dd/mm/yy',
            minDate: '-100Y',
            yearRange: "-100:+0",
 currentText: 'Hoy',
 monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
 monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],
 dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
 dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],
 dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],
            maxDate: new Date()

        });

    });
