jQuery(document).ready(function($) {
  //var orange = 'd37b46';
//  var blue = 'e281ef';
//  var light_blue = 'f8ca00';
//  $('.main_orange_color .box').click(function(){
//	var orange = $(this).attr('data-color');
//	return false;
//  });
//  
//  $('.main_blue_color .box').click(function(){
//	var blue = $(this).attr('data-color');
//	return false;
//  });
//  
//  $('.main_light_blue_color .box').click(function(){
//	var light_blue = $(this).attr('data-color');  
//    return false;
//  });

  $('.switcher .box').click(function(){
    var linkcss = 'http://localhost/test_work3/meeton/wp-content/themes/meeton/';
    var dataCat = $(this).attr('data-cat');
	
	if (dataCat == 'main_orange'){
		var orange = $(this).attr('data-color');	
	}else {var orange = 'd37b46'};
	
	if (dataCat == 'main_blue'){
		var blue = $(this).attr('data-color');	
	}else {var blue = 'e281ef'};
	
	if (dataCat == 'main_light_blue'){
		var light_blue = $(this).attr('data-color');	
	}else {var light_blue = 'f8ca00'};
	
	//alert(orange+blue+light_blue);
	$('link[rel*=jquery]').remove();
    $('head').append('<link rel="stylesheet jquery" href="'+linkcss+'css/color.php?orng='+orange+'&blu='+blue+'&lblu='+light_blue+'" type="text/css" />');
	return false;
  });



  if ($.cookie('boxed') == "yes") {
            $("body").addClass("boxed");
        }

  if ($.cookie('boxed') == "no") {
    $("body").removeClass("boxed");
  }
});

jQuery(document).ready(function($) {
	$("#boxed").click(function(e) { 
	e.preventDefault();
	$('body').addClass("boxed");
    $.cookie('boxed','yes', {expires: 7, path: '/'});
	return false;
	});
	$("#full").click(function(e) { 
	e.preventDefault();
	$('body').removeClass("boxed");
    $.cookie('boxed','no', {expires: 7, path: '/'});
	return false;
	});
});


jQuery(document).ready(function($) {
	$(".switcher .fa-cog").click(function(e) { 
	e.preventDefault();
	$(".switcher").toggleClass("active");
	});
});