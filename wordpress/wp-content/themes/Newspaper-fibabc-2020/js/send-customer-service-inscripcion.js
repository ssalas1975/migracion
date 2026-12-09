/**
 * Main send customer service inscripciones js
 * Envio de customer service id de gigya para forms de inscripcion de videos
 */

var pageURLInscripcion;
var customerServiceId = null;
var gigyaObj = null;
var formValid = false;
var disableSubmit = false;

jQuery(document).ready(function() {
    // console.log('send-custome-service-ready');
    // console.log('---APP---');
    // console.log(app);
    // console.log('---APP---');

    if(Voonto.is.safari()){
        $('input[name="fecha_produccion"]').attr("type", "text");
        $('input[name="fecha_produccion"]').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'yy-mm-dd',
            minDate: '-100Y',
            yearRange: "-100:+0",
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],
            dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],
            onSelect: function(dateText, inst) {
                $('input[name="fecha_produccion"]').attr('value',dateText);
                $('input[name="fecha_estreno"]').datepicker( "option", "minDate", dateText);
            }
        });
        $('input[name="fecha_estreno"]').attr("type", "text");
        $('input[name="fecha_estreno"]').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'yy-mm-dd',
            minDate: '-100Y',
            yearRange: "-100:+0",
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],
            dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],
            onSelect: function(dateText, inst) {
                $('input[name="fecha_estreno"]').attr('value',dateText);
                $('input[name="fecha_produccion"]').datepicker( "option", "maxDate", dateText);
            }
        });
    }
    pageURLInscripcion = jQuery(location).attr('href');
    if( pageURLInscripcion.indexOf('/inscripcion-') !== -1 ){

        jQuery('input[type="submit"].buttonSubmitHide').on('click', function (event) {
            if (disableSubmit == true) {
                return false;
            }
            disableSubmit = true;
            return true;
        });

        jQuery('#no-recibir-notificaciones-check').on('change', function (event) {
            if(this.checked) {
                jQuery('#no-recibir-notificaciones-check').val('true');
            }else{
                jQuery('#no-recibir-notificaciones-check').val('false');
            }
            return true;
        });

        if(typeof customerServiceId == 'undefined' || customerServiceId == null){
            //Envio de customer service id de gigya para forms de inscripcion de videos
            customerServiceId = jQuery('#inscripcionCS_gigyaID').val();
            app.when('vocuser:ready').then(function(gigyaUX) {
                gigyaObj = gigyaUX;
                app.when('vocuser:userdata').then(cargarDatosForm);
            });
        }
    }
});

function sendCSInscripcion(wpcf7Status){
    var wpJsonUrl = jQuery('link[rel="https://api.w.org/"]').prop('href');
    var homeUrl = wpJsonUrl.replace('/wp-json/','');
    if (wpcf7Status == 'mail_sent') {
        homeUrl += '/inscripcion-exito/';
    } else if (wpcf7Status == 'validation_failed') {
        homeUrl = '';
    } else {
        homeUrl += '/inscripcion-error/';
    }

    if(typeof gigyaObj !== 'undefined' && gigyaObj !== null && jQuery.inArray(wpcf7Status, ['mail_sent_ng', 'validation_failed', 'spam', 'aborted']) == -1) {
        gigyaObj.sendCustomerService(customerServiceId, serviceReference).done(function (response) {
            location.replace(homeUrl);
        });
    } else {
        if (homeUrl != '') {
            location.replace(homeUrl);
        }
    }

    disableSubmit = false;
}

function cargarDatosForm(userData){
    var user = userData.responseGetUserInfo.user;
    var UIDGigya = user.UID;
    var nombreUsuario = user.firstName+' '+user.lastName;
    var emailUsuario = user.email;
    // console.log('cargarDatosForm');
    // console.log(UIDGigya);
    // console.log(nombreUsuario);
    // console.log(emailUsuario);
    jQuery('#uid_gigya').val(UIDGigya);
    jQuery('#nombre_usuario').val(nombreUsuario);
    jQuery('#email_usuario').val(emailUsuario);
}