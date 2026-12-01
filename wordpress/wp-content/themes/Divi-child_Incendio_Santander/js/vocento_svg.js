$('canvas').css('display', 'none');

var altoVentana = $(window).height();
var anchoVentana = $(window).width();

//alert ("Ancho Ventana: "+$(window).width());

    $(window).bind("orientationchange", function(event){		
      if (event.orientation)		
        location.reload(true);
    });


var posAlto = '52%';
var posAncho = '-2%';
var anchoMapa = '100%';
var altoMapa = '100%';

var modificador = 1;

$.mobile.loading().hide();

// ************ RESPONSIVE *************

/* LANDSCAPE */
if (altoVentana > anchoVentana) {
    alert("Para ver el mapa interactivo coloca tu móvil en posición horizontal");
/* PORTRAIT */
} else {

    /* Large desktop */
    if (anchoVentana >= 1200){
        modificador=1.2;
    }

    /* Portrait tablet to landscape and desktop */
//    if (anchoVentana >= 768 && anchoVentana<=979 ){
//        alert ("768 y 979");
//    }

    /* Landscape phone to portrait tablet */
    if (anchoVentana <= 767){
        modificador=2.4; 
        posAncho=0;
        posAlto=295;
        $('.introduccion').css('padding-right','0px');
        $('.introduccion').css('font-size','1em');
        $('.pie-foto').css('font-size','0.9em');
        $('.pie-foto-credito').css('font-size','0.7em');
        $('.pie-foto-credito').css('line-height','1.2em');
        $('.contenido').css('padding-left','10px');
        
        /* Iphone 6 */
        if (anchoVentana==667){
          posAlto=279;  
        }
        /* Iphone 6 Plus */
        if (anchoVentana==736){
          posAlto=270;  
        }
        
        /* Nokia Lumia */
        if (anchoVentana==533){
          posAlto=30;
          posAncho=-50;
          modificador=6;
        }
        
    }

    /* Landscape phones and down */
    if (anchoVentana <= 480){
        modificador=2.8; 
        posAncho=5;
        posAlto=235;
    }

    /* Smartphones (landscape) ----------- */
    if (anchoVentana <= 321 ){
        modificador = 5;
    }

    /* iPads ----------- */
    if (anchoVentana>=768 && anchoVentana<=1024){ 
        modificador=1.6; 
        posAncho=6; 
    }  // OK

    /* Desktops and laptops ----------- */
    if (anchoVentana>=1224 && anchoVentana<1546){
        posAlto = 476;
        posAncho = 46;
    }

    if (anchoVentana>=1546 && anchoVentana<1824){
        posAlto = 750;
        posAncho = 70;
        modificador=0.8;
        if(anchoVentana==1583){
            posAlto = 380;
            posAncho = 30;
            anchoMapa = "90%";
            altoMapa = "90%";
        }
        if (altoVentana>=1043){
            posAlto = 800;
        }

    }

    /* Large screens ----------- */
//    if (anchoVentana>=1824){
//        alert ("mas 1824");
//    }

    /* iPhone 4 and high pixel ratio devices ----------- */
    //@media
    //only screen and (-webkit-min-device-pixel-ratio : 1.5),
    //only screen and (min-device-pixel-ratio : 1.5) { }
 
    
}

$(document).ready(function () {   
    
    $('.mapa').css('top', posAlto);
    $('.mapa').css('right', posAncho);

    $('.mapa').css('width', anchoMapa);
    $('.mapa').css('height', altoMapa);
});


// Oculto todos los elementos menos el limite del mapa
for (a = 14; a < 20; a++) {
    $('.cls-' + a).css('display', 'none');
}

for (b = 2; b < 12; b++) {
    $('#punto' + b).css('display', 'none');
}

// Inicio el controlador
var controller = new ScrollMagic.Controller();

// FASES DEL INCENDIO
var faseTest = new TimelineMax()
        .add(TweenMax.to('.mapa', 0, {x: 480 / modificador, y: -898 / modificador}))
        .add(TweenMax.to('.mapa', 0, {scaleX: 0.5, scaleY: 0.5}));

var faseInicial = new TimelineMax()
        .add(TweenMax.fromTo('.cls-19', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var primeraFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 0.9, {scaleX: 1.7, scaleY: 1.7}))
        .add(TweenMax.to('.mapa', 0.9, {x: 910 / modificador, y: -2250 / modificador}))
        .add(TweenMax.fromTo('#punto2', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}))
        .add(TweenMax.fromTo('.cls-18', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));
;

var segundaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {scaleX: 1.9, scaleY: 1.9}))
        .add(TweenMax.to('.mapa', 0.9, {x: -640 / modificador, y: -2208 / modificador}))
        .add(TweenMax.fromTo('#punto3', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}))
        .add(TweenMax.fromTo('.cls-17', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));
;

var terceraFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {x: 260 / modificador, y: -1510 / modificador}))
        .add(TweenMax.to('.mapa', 1, {scaleX: 1.5, scaleY: 1.5}))
        .add(TweenMax.fromTo('#punto4', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var cuartaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {x: 670 / modificador, y: -1380 / modificador}))
        .add(TweenMax.fromTo('#punto5', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}))
        .add(TweenMax.fromTo('.cls-16', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var quintaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {x: 800 / modificador, y: -965 / modificador}))
        .add(TweenMax.fromTo('#punto6', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}))
        .add(TweenMax.fromTo('.cls-15', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var sextaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {x: 845 / modificador, y: -406 / modificador}))
        .add(TweenMax.fromTo('#punto7', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}))
        .add(TweenMax.fromTo('.cls-14', 2.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var septimaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 1, {x: 230 / modificador, y: -1030 / modificador}))
        .add(TweenMax.fromTo('#punto8', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var octavaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 0.9, {x: 20 / modificador, y: -660 / modificador}))
        .add(TweenMax.fromTo('#punto9', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var novenaFase = new TimelineMax()
        .add(TweenMax.to('.mapa', 0.9, {x: -235 / modificador, y: -1675 / modificador}))
        .add(TweenMax.fromTo('#punto10', 0.9, {opacity: 0}, {opacity: 1, display: 'block'}));

var faseFinal = new TimelineMax()
        .add(TweenMax.to('.mapa', 0.1, {x: 480 / modificador, y: -898 / modificador}))
        .add(TweenMax.to('.mapa', 0.9, {scaleX: 0.5, scaleY: 0.5}));


// Construyo escenas  
var test = new ScrollMagic.Scene({triggerElement: "#trigger00", duration: 0, tweenChanges: true})
        .setTween(faseTest)
        .addIndicators()
        .addTo(controller);

var faseInicio = new ScrollMagic.Scene({triggerElement: "#trigger0", duration: 0, tweenChanges: true})
        .setTween(faseInicial)
        .addIndicators()
        .addTo(controller);
// Escena 1
var escena1 = new ScrollMagic.Scene({triggerElement: "#trigger1", duration: 100, tweenChanges: true})
        .setTween(primeraFase)
        .addIndicators()
        .addTo(controller);

var escena2 = new ScrollMagic.Scene({triggerElement: "#trigger2", duration: 100, tweenChanges: true})
        .setTween(segundaFase)
        .addIndicators()
        .addTo(controller);

// Escena 3 (Ampliar width height)
var escena3 = new ScrollMagic.Scene({triggerElement: "#trigger3", duration: 100, tweenChanges: true})
        .setTween(terceraFase)
        .addIndicators()
        .addTo(controller);

// Escena 4
var escena4 = new ScrollMagic.Scene({triggerElement: "#trigger4", duration: 100, tweenChanges: true})
        .setTween(cuartaFase)
        .addIndicators()
        .addTo(controller);

// Escena 5
var escena5 = new ScrollMagic.Scene({triggerElement: "#trigger5", duration: 100, tweenChanges: true})
        .setTween(quintaFase)
        .addIndicators()
        .addTo(controller);

// Escena 6
var escena6 = new ScrollMagic.Scene({triggerElement: "#trigger6", duration: 100, tweenChanges: true})
        .setTween(sextaFase)
        .addIndicators()
        .addTo(controller);

// Escena 7
var escena7 = new ScrollMagic.Scene({triggerElement: "#trigger7", duration: 100, tweenChanges: true})
        .setTween(septimaFase)
        .addIndicators()
        .addTo(controller);

// Escena 8
var escena8 = new ScrollMagic.Scene({triggerElement: "#trigger8", duration: 100, tweenChanges: true})
        .setTween(octavaFase)
        .addIndicators()
        .addTo(controller);

// Escena 9
var escena9 = new ScrollMagic.Scene({triggerElement: "#trigger9", duration: 100, tweenChanges: true})
        .setTween(novenaFase)
        .addIndicators()
        .addTo(controller);

// Escena Final
var escenaFinal = new ScrollMagic.Scene({triggerElement: "#trigger10", duration: 100, tweenChanges: true})
        .setTween(faseFinal)
        .addIndicators()
        .addTo(controller);
