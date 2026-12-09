/**
 * Main votaciones js
 * Gestionamos las votaciones de videos en la herramienta de concursos y en este mismo WordPress
 */
//var fbLogged = false;
var concursoID;
var candidatoID;
var userProfile;
var userData;
var object;
var urlAPIconcursos;
var serviceReference = null; //fibabc - fibabc_0190 - 190
var serviceId = null;
var reCaptchaSolved = false;
var numVotos = 0;
var votacionesRecibidas;
var valoracionesRecibidas;
const app = Voonto.getInstance();
var authenticated = false;
var pageURL = null;
var pageVote = false;
var concursoIsOpen = false;
var alreadyVoted = false;

jQuery(document).ready(function() {
    // console.log('votaciones.js-ready-1');
    // console.log('---APP---');
    // console.log(app);
    // console.log('---APP---');

    concursoID = jQuery('#concursoId').val();
    urlAPIconcursos = jQuery('#urlConcursos').val();

    pageURL = jQuery(location).attr('href');
    if( ((pageURL.indexOf('/cortos/') !== -1) || (pageURL.indexOf('/i-cortos/') !== -1) || (pageURL.indexOf('/60seg/') !== -1)) && (jQuery('.valora-cuadro').is(':visible'))  ){
        pageVote = true;
        candidatoID = jQuery('#candidatoID').val();
        //Envio de customer service id de gigya para forms de votaciones de videos
        serviceId = jQuery('#votacionCS_gigyaID').val();
        serviceReference = jQuery('#votacionSR_gigyaID').val();

        goToLoginNotVote();
        obtenerInfoGeneralConcurso();
        updateCuadroDeValoracion();

    }else{
        pageVote = false;
        goToLogin();
    }
    //console.log('ready-pageVote:' + pageVote);
});

function goToLoginNotVote(){
    app.when('vocuser:ready').then(function(gigyaUX) {
        var userType = gigyaUX.getUserType();
        if (userType == 'anonimo') {
            authenticated = false;
            showElementsToVote(gigyaUX);
        }
    });
}

/* Obtener la info general del concurso */
function obtenerInfoGeneralConcurso () {

    jQuery.post(urlAPIconcursos+"concurso/json/id/" + concursoID, null, function(data) {
        // console.log('---obtenerInfoGeneralConcurso---');
        // console.log(data);
        // console.log('---obtenerInfoGeneralConcurso---');

        estadoConcurso = data.datosgenerales.state;
        fechaFinConcurso = data.datosgenerales.end_date;
        fechaFinConcurso = fechaFinConcurso.substring(0, 10);
        fechaFinConcurso = new Date(fechaFinConcurso);
        var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth() + 1; //January is 0!
        var yyyy = today.getFullYear();
        if (dd < 10) {
            dd = '0' + dd;
        }
        if (mm < 10) {
            mm = '0' + mm;
        }
        var fTodayStr = yyyy + '-' + mm + '-' + dd;
        fechaVotacion = new Date(fTodayStr);

        concursoIsOpen = comprobarConcursoActivo(estadoConcurso, fechaFinConcurso, fechaVotacion);
    },'json');
}
/*
* Se establece esta función-callback en el div de reCaptcha
* (data-callback="recaptchaVoteCallback")
* en:wp-content\themes\Newspaper-fibabc\loop-single-common-video.php
 */
function recaptchaVoteCallback(){

    reCaptchaSolved = false;
    var responseCaptcha = grecaptcha.getResponse();
    if(responseCaptcha.length !== 0){
        var postValues = {'response':responseCaptcha};
        jQuery.ajax({
            url: '/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/controller/verifyRecaptchaController.php',
            type: "post",
            data: postValues ,
            dataType: 'JSON',
            success: function (response) {
                if(response.success){
                    //console.log(response.success);
                    reCaptchaSolved = true;

                }
                return reCaptchaSolved;
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
                reCaptchaSolved = false;
                return reCaptchaSolved;
            }
        });
    }
    //validar si se ha rellenado el reCAPTCHA
    // var rcResponse = grecaptcha.getResponse();
    // console.log('reCAPTCHA:' + rcResponse);
    // if(rcResponse.length !== 0){
    //     reCaptchaSolved = true;
    // }
    // return reCaptchaSolved;
}

/*
* Se establece esta función-callback en el div de reCaptcha
* (data-expired-callback="recaptchaExpiredCallback")
* en:wp-content\themes\Newspaper-fibabc\loop-single-common-video.php
 */
function recaptchaExpiredCallback(){
    reCaptchaSolved = false;
    showVotesMessages(null, false);
}

app.when('vocuser:accountsondataready').then((account) => {
    //console.log('accountsondataready-page:' + pageVote);
    if(pageVote) {
        //console.log('votaciones.js-accountsondataready-1');
        var gigyaEvent = account.responseAccountsOnDataReady;
        profile = gigyaEvent.profile;
        data = gigyaEvent.data;
        if (0 == gigyaEvent.errorCode) {
            authenticated = (gigyaEvent.UID && gigyaEvent.UID != '');
        }
        if (authenticated) {
            //console.log('votaciones.js-accountsondataready-is-authenticated');
            showElementsToVote(false);
            userProfile = profile;
            userData = data;
        } else {
            //console.log('votaciones.js-hideElementsToVote');
            hideElementsToVote();
        }

        //console.log('votaciones.js-accountsondataready...llamando a vocuser:userdata');
        app.when('vocuser:userdata').then(comprobarUsuarioVotacion);
    }/*else{
        //console.log('no es pagina de votaciones');
    }*/
});

/*
* goToLogin - Las páginas de inscripción de videos estan protegidas bajo login
* (si no se está autenticado entonces se debe redirigir al login de gigya)
*/
function goToLogin(){
    app.when('vocuser:ready').then(function(gigyaUX) {
        //console.log('app.when-vocuser:ready');
        var userType = gigyaUX.getUserType();
        pageURL = jQuery(location).attr('href');
        if( (pageURL.indexOf('/inscripcion-cortometraje') !== -1) || (pageURL.indexOf('/inscripcion-icorto') !== -1) || (pageURL.indexOf('/inscripcion-60segs') !== -1) ){

            //mostramos capa de "cargando..."
            jQuery('#capaCargando').css('display', 'none');
            if (userType !== 'anonimo') {
                //mostramos form de inscripcion
                jQuery('#formulario-inscripcion').css('display', 'block');
            }else{
                //mostrams mensaje de "redirigiendo al registro..." (esperamos 2 seg y redirigimos al login de gigya)
                jQuery('#contenedor-mensaje-login').css('display', 'block');
                if(gigyaUX != null){
                    setTimeout(waitingOneSecond(gigyaUX, serviceId, serviceReference), 120000);
                }
            }
        }
    });
}

function waitingOneSecond (gigyaUX, serviceId, serviceReference){
    gigyaUX.updateCustomerServiceInCookieVocUser(serviceId, serviceReference);
    gigyaUX.showLogin();
}

function comprobarUsuarioVotacion (object){
    //console.log('comprobarUsuarioVotacion');

    if (typeof(concursoID) == "undefined" || typeof(candidatoID) == "undefined") {
        //console.log('comprobarUsuarioVotacion-if-check-for-undefined-values');
        return false;
    }

    //console.log('comprobarUsuarioVotacion-continue...');
    var user = object.responseGetUserInfo.user;
    if (!user || !userData || !userProfile) {
        return false;
    }

    var location = "";
    var providerId = "";
    if(user.identities != null && user.identities.facebook != null && user.identities.facebook.providerUID != "")
    {
        providerId = user.identities.facebook.providerUID;
    }

    var location = "";
    if (user.locale) {
        location = user.locale;
    }

    var arrData = {name: user.firstName+' '+user.lastName, nickname: user.nickname, email: user.email, UID: user.UID, facebook: providerId};
    var urlContestLogin = urlAPIconcursos+"contest/login";
    urlContestLogin = urlContestLogin.replace('/v1/', '/');
    //console.log('urlContestLogin:' + urlContestLogin);

    jQuery.post(urlContestLogin,JSON.stringify(arrData),function(data) {
        var dataUserId = data.user.id;
        $.getJSON(urlAPIconcursos+"concurso/json/"+concursoID+"/"+dataUserId+"/last", function(data) {
            if (data) {
                var wpIP = jQuery('#wpIP').val();//ip del usuario
                var urlContestCanVote = urlAPIconcursos+"contest/can-vote-modelo/";
                urlContestCanVote = urlContestCanVote.replace('/v1/', '/');
                $.getJSON(urlContestCanVote+concursoID+"/"+candidatoID+"/"+user.UID+"/"+wpIP, function(item) {
                    if (item && item.code === 200) {
                        //Mostramos la votación
                        //console.log('comprobarUsuarioVotacion-Mostramos la votación');
                    } else {
                        //Ocultamos la votación
                        if(item.message == 'Ya has votado a este modelo en este concurso') {
                            if (candidatoID == data.question) {
                                //Mostramos mensaje de Vídeo Votado
                                //console.log('comprobarUsuarioVotacion-Mostramos mensaje de Vídeo Votado');
                                showVotesMessages('Votación repetida. Sólo se admiten votaciones al mismo corto con un mismo usuario cada 6 horas.', true);
                                hideElementsToVote();
                            }
                            /*else {
                                //Mostramos mensaje de Votar en xxx horas
                                //console.log('comprobarUsuarioVotacion-Mostramos mensaje de Votar en xxx horas');
                                showVotesMessages('Votación repetida. Sólo se admiten votaciones al mismo corto con un mismo usuario cada 6 horas.', true);
                            }*/
                        }else{
                            //Mostramos mensaje votación cerrada
                            //console.log('comprobarUsuarioVotacion-Mostramos mensaje votación cerrada');
                            //showVotesMessages('Lo sentimos, el periodo de votación de este certamen está cerrado.', true);
                            //showVotesMessages('Lo sentimos, la fase de competición de esta edición ha finalizado', true);
                            showVotesMessages('La fase de votaciones de FIBABC 2020 ha finalizado. Esperamos tu participación el próximo año. Gracias.', true);
                            hideElementsToVote();
                        }
                    }
                }).fail(function() {
                    //Error. Ocultamos la votación
                    //console.log('comprobarUsuarioVotacion-Error. Ocultamos la votación-1');
                    showVotesMessages('Ha ocurrido un error, por favor, inténtalo de nuevo más tarde.', true);
                });
            } else {
                var urlContestCanVote = urlAPIconcursos+"contest/can-vote-modelo/";
                urlContestCanVote = urlContestCanVote.replace('/v1/', '/');
                var wpIP = jQuery('#wpIP').val();//ip del usuario
                $.getJSON(urlContestCanVote+concursoID+"/"+candidatoID+"/"+user.UID+"/"+wpIP, function(item) {
                    if (item && item.code !== 200 && item.message === 'El concurso no está abierto') {
                        //Mostramos mensaje votación cerrada
                        //console.log('comprobarUsuarioVotacion-Mostramos mensaje votación cerrada');
                        showVotesMessages('La votación no está abierta', true);
                    }

                }).fail(function() {
                    //Error. Ocultamos la votación
                    //console.log('comprobarUsuarioVotacion-Error. Ocultamos la votación-2');
                    showVotesMessages('Lo sentimos, ha ocurrido un error, por favor, inténtalo más tarde.', true);
                });
                //console.log('comprobarUsuarioVotacion-Error al obtener el último vídeo votado IN');
                //showVotesMessages('4-Ha ocurrido un error, por favor, inténtalo más tarde.', true);
            }
        }).fail(function() {
            //console.log('comprobarUsuarioVotacion-Error al obtener el último vídeo votado OUT');
            showVotesMessages('Ha ocurrido un error, por favor, inténtalo más tarde.', true);
        });
    },'json');
}


/* Votar un video */
function votarVideo() {

    //console.log('votarVideo()');
    showVotesMessages(null, false);

    if(reCaptchaSolved){

        showLoading(true);

        app.when('vocuser:ready').then(function(gigyaUX) {
            //console.log('app.when-vocuser:ready');
            var userType = gigyaUX.getUserType();
            //console.log('userType:' + userType);
            if (userType !== 'anonimo') {
                //console.log('userType-OK');
                gigyaUX.sendCustomerService(serviceId, serviceReference).done(function (response) {  //seteo
                    app.when('vocuser:userdata').then(votarVideoData);
                });
            }else{
                //console.log('userType-NOT-OK');
                gigyaUX.updateCustomerServiceInCookieVocUser(serviceId, serviceReference);
                gigyaUX.showLogin();
                return false;
            }
        });
    }else{
        showVotesMessages('Por favor, confirme que no es un robot y vuelva a intentarlo', true);
        showLoading(false);
    }
}


/* Mostrar mensajes por pantalla para el usuario que vota*/
function showVotesMessages(text, show){

    var display = '';

    //establecer el texto para la caja de mensajes
    if(text != null){
        jQuery('#votesMessages').html(text);
    }

    //ocultar o mostrar la caja de mensajes
    if(show){
        display = 'block';
    }else{
        display = 'none';
    }
    jQuery('#votesMessages').css('display', display);
}

/* Comprobar fechas (para saber si esta en marcha el concurso) y el estado del concurso (estado=1 es abierto)*/
function comprobarConcursoActivo(estadoConcurso, fechaFinConcurso, fechaVotacion){

    // console.log('--comprobarConcursoActivo--');
    //
    // console.log('estado:' + estadoConcurso);
    // console.log('fechaVotacion:' + fechaVotacion);
    // console.log('fechaFinConcurso:' + fechaFinConcurso);

    if( (estadoConcurso == 1) && (fechaVotacion <=  fechaFinConcurso) ){
        //console.log('--ESTA ACTIVO Y EN FECHA--');
        return true;
    }else{
        //console.log('--NO ESTA ACTIVO O EN FECHA--');
        return false;
    }
}

function votarVideoData(userData) {

    // console.log('votarVideoData(userData)');
    // console.log(userData);

    customizeStars();

    var user = userData.responseGetUserInfo.user;
    var location = "";
    var providerId = "";
    if(user.identities != null && user.identities.facebook != null && user.identities.facebook.providerUID != "")
    {
        providerId = user.identities.facebook.providerUID;
    }

    var location = "";
    if (user.locale) {
        location = user.locale;
    }

    var arrData = {name: user.firstName+' '+user.lastName, nickname: user.nickname, email: user.email, UID: user.UID, facebook: providerId};

    // console.log('---votarVideoData(userData)-arrData---');
    // console.log(arrData);
    // console.log('---votarVideoData(userData)-arrData---');

    //Login en la herramienta de concursos
    var urlContestLogin = urlAPIconcursos+"contest/login";
    urlContestLogin = urlContestLogin.replace('/v1/', '/');

    //console.log('urlContestLogin:' + urlContestLogin);
    jQuery.post(urlContestLogin,JSON.stringify(arrData),function(data) {

        // console.log('----dataUser----');
        // console.log(data.user);
        // console.log('----dataUser----');

        var dataUserId = data.user.id;
        //obtenemos la ip del usuario
        var wpIP = jQuery('#wpIP').val();//ip del usuario
        var arr_vote = {contest: concursoID, catid: candidatoID, user: dataUserId, token: user.UID, subjetive: 0, numVotos: numVotos, wpIP: wpIP};

        // console.log('---arr_vote--');
        // console.log(arr_vote);
        // console.log('---arr_vote--');
        // console.log('votarVideoData-se ha hecho contest-login y continuamos...');

        showLoading(false);

        if(concursoIsOpen){
            //console.log('se puede votar porque estamos en fecha de competicion');

            var responseVotar = 0;
            var urlContestVote = urlAPIconcursos+"contest/modelo/vote-modelo/";
            urlContestVote = urlContestVote.replace('/v1/', '/');

            //console.log('---'+urlContestVote+'--');

            jQuery.post(urlContestVote,JSON.stringify(arr_vote),function(data) {
                responseVotar = data.code;
                responseMessage = data.message;
                //console.log('contest/modelo/vote/ - responseVotar:' + responseVotar);
                //console.log('contest/modelo/vote/ - responseVotar:' + responseMessage);

                showLoading(false);

                if (responseVotar == 200) {
                    //console.log('votarVideoData-Mostrar mensaje Gracias por votar...con el USER-ID' + user.UID);

                    alreadyVoted = true;
                    showVotesMessages('<i class="iconoCheckVotacion fa fa-check-circle"></i> Gracias por votar', true);
                    updateCuadroDeValoracion();
                    //hideElementsToVote();

                }else{
                    showVotesMessages('Lo sentimos, ocurrió un error durante la votación:' + responseMessage, true);
                }
            },'json');

        }else{
            //showVotesMessages('Lo sentimos, la fase de competición de esta edición ha finalizado', true);
            showVotesMessages('La fase de votaciones de FIBABC 2020 ha finalizado. Esperamos tu participación el próximo año. Gracias.', true);
            hideElementsToVote();
        }
    },'json');
}

function updateCuadroDeValoracion(){

    //llamar a herramienta de concursos
    jQuery.post(urlAPIconcursos+"concurso/json/"+concursoID+"/id_category/candidates/ranking",function(res) {
        if (res && res[0].options != 'undefined') {
            for (var i = 0; i < res.length; i++)
                for (var j = 0; j < res[i].options.length; j++) {
                    //console.log('el candidato es ' + candidatoID + 'y el item es ' + res[i].options[j].id );
                    if(res[i].options[j].id == candidatoID){
                        //votacionesRecibidas = res[i].options[j].rank;
                        votacionesRecibidas = res[i].options[j].rank_summatory;
                        valoracionesRecibidas = res[i].options[j].media_votes;
                        //console.log(votacionesRecibidas);
                        //console.log(valoracionesRecibidas);
                    }
                }
        }
        if(votacionesRecibidas != null){
            jQuery('#votosAcumulados').html(votacionesRecibidas);
        }else{
            jQuery('li.votos').css('display', 'none');
        }
        if(valoracionesRecibidas != null){
            jQuery('#valoracionesAcumuladas').html(valoracionesRecibidas);

            valoracionesRecibidas = parseInt(valoracionesRecibidas);

            var stringStars = '';
            var starStr = '<i class="td-icon-star"></i>';
            var starStrEmpty = '<i class="td-icon-star-empty"></i>';

            if(valoracionesRecibidas == 0){
                for(var i = 0; i < 5; i++){
                    stringStars += starStrEmpty;
                }
            }else{
                //estrellas negras tantas como sea la valoracion (desde 0 hasta $numberStars)
                for(var i = 0; i < valoracionesRecibidas; i++){
                    stringStars += starStr;
                }
                //estrellas blancas (desde $numberStars hasta $maxStarsNumber)
                for(var i = valoracionesRecibidas; i < 5; i++){
                    stringStars += starStrEmpty;
                }
            }
            jQuery('.stars-valoraciones').html(stringStars);
        }
    },'json');
}

/* Lógica para marcar/desmarcar las estrellas de votos */
function customizeStars(){
    jQuery('.td-icon-star-link-vote').each(function(index) {
        var elementScore = jQuery(this).data('score');
        if(elementScore <= numVotos){
            jQuery(this).children().removeClass('td-icon-star-empty');
            jQuery(this).children().addClass('td-icon-star');
        }else{
            jQuery(this).children().removeClass('td-icon-star');
            jQuery(this).children().addClass('td-icon-star-empty');
        }
    });
}

/* Mostrar la caja de estrellas y el reCAPTCHA */
function showElementsToVote(gigyaUX) {
    //console.log('showElementsToVote');
    if(authenticated){
        jQuery('.contenedor-captcha').css('display', 'block');
    }

    jQuery('.td-icon-star-link-vote').on("click",function() {
        if(alreadyVoted == false){
            if(authenticated){
                numVotos = jQuery(this).data('score');
                votarVideo();
            }else{
                showVotesMessages('Debe estar logeado para continuar. Redirigiendo, espere por favor...', true);
                if(gigyaUX !== false){
                    setTimeout(waitingOneSecond(gigyaUX, serviceId, serviceReference), 120000);
                }
            }
        }else{
            showVotesMessages('Lo sentimos, sólo se admiten votaciones al mismo corto con un mismo usuario cada 6 horas.', true);
        }
    });
}

/* Ocultar la caja de estrellas y el reCAPTCHA */
function hideElementsToVote() {
    jQuery('.valora-cuadro').css('display', 'none');
}

/* Mostrar capa con gif de Loading.... */
function showLoading(show){
    var display = 'none';
    var displayStars = 'inline';
    if(show){
        display = 'block';
        displayStars = 'none';
    }
    jQuery('#imgLoading').css('display', display);
    jQuery('#starsSpan').css('display', displayStars);
}