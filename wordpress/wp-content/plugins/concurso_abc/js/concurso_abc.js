var fbLogged = false;

var concursoID;
var candidatoID;
var userProfile;
var userData;
var object;
var opcionVotar = "dia";
var urlAPIconcursos_des = "https://des.promociones.abc.es/API/";
var urlAPIconcursos_pre = "https://pre.participa.abc.es/API/";
var urlAPIconcursos_pro = "https://participa.abc.es/API/";
var urlAPIconcursos = urlAPIconcursos_pro;
var serviceReference = "coche_anno";
var serviceId = "140";

function comprobarUsuarioVotacion (object){
    console.log('CONCUROS ID',concursoID);
	if (typeof(concursoID) == "undefined" || typeof(candidatoID) == "undefined") {
        return false;
    }

	var respuestaStr = "";
    var user = object.responseGetUserInfo.user;

    if (!user || !userData || !userProfile) {
        return false;
    }

    respuestaStr = $("#respuesta").val();
    var birthday = "";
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
    jQuery.post(urlAPIconcursos+"contest/login",JSON.stringify(arrData),function(data) {
        var dataUserId = data.user.id;
        
        $.getJSON(urlAPIconcursos+"v1/concurso/json/"+concursoID+"/"+dataUserId+"/last", function(data) {
            if (data) {
                $.getJSON(urlAPIconcursos+"contest/can-vote/"+concursoID+"/"+user.UID, function(item) {
                        if (item && item.code === 200) {
                                $("#btn-votar-detail").show();
                        } else {
                            if(item.message == 'Ya has participado en este concurso') {
                                if (candidatoID == data.question) {
                                    $('#btn-votado-detail').text('Votado');
                                    $('#btn-votado-detail').css('display', 'block');
                                    $('#btn-votar-detail').hide();
                                } else {
                                    //$('#btn-votar-detail').parent().append('<span id="btn-votar-detail-votado">Vuelve a votar en 24 horas</span>');
                                    $('#btn-votado-detail').text('Vuelve a votar en 24 h');
                                    $('#btn-votado-detail').css('display', 'block');
                                    $('#btn-votar-detail').hide();
                                }
                                $('.coche-candidato').find('.botonera').each(function () {
                                    if ($(this).find('span.btn-votar').attr('id') != 'candidato-' + data.question) {
                                        $(this).find('.vuelve-manana').show();
                                        $(this).find('span.btn-votar').remove();
                                    } else {
                                        $(this).parent().find('.cuna-votado').show();
                                        $(this).find('span.btn-votar').remove();
                                    }
                                });
                            }else{
                                $('#btn-votado-detail').text('Votación cerrada');
                                $('#btn-votado-detail').css('display', 'block');
                                $('#btn-votar-detail').hide();
                                $('.coche-candidato').find('.botonera').each(function () {
                                    $(this).find('.vuelve-manana').text('Votación cerrada');
                                    $(this).find('.vuelve-manana').show();
                                    $(this).find('span.btn-votar').remove();
                                });
                            }

                        }
                }).fail(function() {
                        jQuery("#btn-votar-detail").hide();
                });
                $('#coche-'+data.question+'').addClass("active");
                //$('.coche-candidato .botonera a.btn-votar#candidato-'+data.question+'').parent().append('<span id="btn-votar-votado">Votado</span>');
                //$('.coche-candidato .botonera a.btn-votar#candidato-'+data.question+'').parent().find('.cuna-votado').show();
                //$('.coche-candidato .botonera a.btn-votar#candidato-'+data.question+'').remove();
            } else {
                $.getJSON(urlAPIconcursos+"contest/can-vote/"+concursoID+"/"+user.UID, function(item) {
                    if (item && item.code !== 200 && item.message === 'El concurso no está abierto') {
                        $('#btn-votado-detail').text('Votación cerrada');
                        $('#btn-votado-detail').css('display', 'block');
                        $('#btn-votar-detail').hide();
                        $('.coche-candidato').find('.botonera').each(function () {
                            $(this).find('.vuelve-manana').text('Votación cerrada');
                            $(this).find('.vuelve-manana').show();
                            $(this).find('span.btn-votar').remove();
                        });
                    }

                }).fail(function() {
                    jQuery("#btn-votar-detail").hide();
                });
                console.log('Error al obtener el ultimo coche votado IN');
            }
        }).fail(function() {
            console.log('Error al obtener el ultimo coche votado OUT');
        });
    },'json');
}

function votarCoche() {
    Voonto.getInstance().when('vocuser:ready').then(function(gigyaUX) {
        var userType = gigyaUX.getUserType();
        if (userType !== 'anonimo') {
            gigyaUX.sendCustomerService(serviceId, serviceReference).done(function (response) {  //seteo
                Voonto.getInstance().when('vocuser:userdata').then(votarCocheData);
            });
        }else{
            gigyaUX.updateCustomerServiceInCookieVocUser(serviceId, serviceReference);
            gigyaUX.showLogin();
            //window.location.href = "https://secure.abc.es/login/login.html";
            jQuery("#btn-votar-detail").one("click",votarCoche);
            jQuery(".row-candidatos").one("click",votarCoche);
            return false;
        }
    });
}

function votarCocheData (userData) {
    var respuestaStr = "";

    var user = userData.responseGetUserInfo.user;
    var birthday = "";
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
    jQuery.post(urlAPIconcursos+"contest/login",JSON.stringify(arrData),function(data) {
        var dataUserId = data.user.id;
        var arr_vote = {contest: concursoID, catid: candidatoID, user: dataUserId, token: user.UID, subjetive: 0};
        var responseVotar = 0;
        jQuery.post(urlAPIconcursos+"contest/modelo/vote/",JSON.stringify(arr_vote),function(data) {
            responseVotar = data.code;
            if (responseVotar == 200) {
                jQuery.post(urlAPIconcursos+"v1/concurso/json/"+concursoID+"/id_category/candidates/ranking",function(res) {
                    if (res && res[0].options != 'undefined') {
                        jQuery('#listado-coches-votos').html('');
                        jQuery('#listado-coches-votos').append('<thead><tr><th>Puesto</th><th>Modelo coche</th><th>Votos</th></tr></thead>');

                        jQuery('#listado-coches-votos').append('<tbody>');
                        var resultados = res[0].options;
                        resultados.sort(function ordenar_por_rank(a,b){
                            if(a.rank === undefined){
                                a.rank = 0;
                            }
                            if(b.rank === undefined){
                                b.rank = 0;
                            }
                            a = parseInt(a.rank);
                            b = parseInt(b.rank);
                            if(a < b) {
                                return 1;
                            } else if (a > b) {
                                return -1;
                            }
                            return 0;
                        });
                        var i = 1;
                        var total = 0;
                        resultados.forEach(function (list) {
                            total += parseInt(list.rank);
                        });
                        resultados.forEach(function (coche) {
                            jQuery('#listado-coches-votos').append('<tr id="coche-'+coche.id+'" class="rank-coche'+((i % 2 != 0) ? '1' : '2')+'"><td>'+i+'</td><td>'+coche.name+'</td><td>'+(parseInt(coche.rank) * 100 / total).toFixed(2)+' %</td></tr>');
                            i++;
                        });
                        jQuery('</tbody></table>');
                        $('#coche-'+candidatoID+'').addClass("active");
                    }
                },'json');

                jQuery("#graciasVotar").show();
                $.getJSON(urlAPIconcursos+"contest/can-vote/"+concursoID+"/"+user.UID, function(data) {
                        if (data && data.code === 200) {
                            $('#btn-votado-detail').text('Votado');
                            $('#btn-votado-detail').css('display', 'block');
                            $('#btn-votar-detail').hide();
                            $('.coche-candidato .botonera span.btn-votar#candidato-'+candidatoID+'').parent().find('.cuna-votado').show();
                            $('.coche-candidato .botonera span.btn-votar#candidato-'+candidatoID+'').remove();
                        } else {
                            $('#btn-votado-detail').text('Votado');
                            $('#btn-votado-detail').css('display', 'block');
                            $('#btn-votar-detail').hide();
                            $('.coche-candidato').find('.botonera').each(function () {
                                if($(this).find('span.btn-votar').attr('id') != 'candidato-'+candidatoID){
                                    $(this).find('.vuelve-manana').show();
                                    $(this).find('span.btn-votar').remove();
                                }else{
                                    $(this).parent().find('.cuna-votado').show();
                                    $(this).find('span.btn-votar').remove();
                                }
                            });
                        }
                }).fail(function() {
                    jQuery("#btn-votar-detail").show();
                });
            }
        },'json');
    },'json');
}

function ksort(obj){
    var keys = Object.keys(obj).sort()
        , sortedObj = {};

    for(var i in keys) {
        sortedObj[keys[i]] = obj[keys[i]];
    }

    return sortedObj;
}