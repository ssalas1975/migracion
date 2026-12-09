/**
 * Main send customer service inscripciones js
 * Envio de customer service id de gigya para forms de inscripcion de videos
 */

var pageURLInscripcion;
var customerServiceId = null;
var gigyaObj = null;

jQuery(document).ready(function() {
    // console.log('send-custome-service-ready');
    // console.log('---APP---');
    // console.log(app);
    // console.log('---APP---');

    pageURLInscripcion = jQuery(location).attr('href');
    if( pageURLInscripcion.indexOf('/inscripcion-') !== -1 ){

        jQuery('#no-recibir-notificaciones-check').on('change', function (event) {
            if(this.checked) {
                jQuery('#no-recibir-notificaciones-check').val('true');
            }else{
                jQuery('#no-recibir-notificaciones-check').val('false');
            }
            return true;
        });

        var urlLoadingSpinnerForm = jQuery('#hidden-imgLoadingDestacados').val();
        $("img.ajax-loader").attr("src", urlLoadingSpinnerForm);

        //console.log('pagina inscripciones');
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

/*
En inscripcionoFormController se decide llamar a esta funcion si la inscripcion fue bien para poder enviar el CS_ID
 */
function sendCSInscripcion(){
    //console.log('sendCSInscripcion');
    if(typeof gigyaObj !== 'undefined' && gigyaObj !== null){
        gigyaObj.sendCustomerService(customerServiceId, serviceReference).done(function (response) {
            location.replace('/inscripcion-exito');
        });
    }else{
        location.replace('/error');
    }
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