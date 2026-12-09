$(document).ready(function(){

	if( $( "#configurador-detail-template" ).length > 0 ){	
		var source   = $("#configurador-detail-template").html();
		var template = Handlebars.compile(source);

		if ($(window).width() < 820) {
			$('.tab .tab-item').removeClass('active')
			$('.tab-data').removeClass('active');
		}
		
		$('.tab .tab-item').on('click', function( e ){
			e.preventDefault();

			var _href = $(this).attr('href');
			if( _href == "#tab-tapiceria" ){
				if( $('.item-container.active', '#tab-tapiceria').length > 0 ){
					$('.item-container.active', '#tab-tapiceria').trigger('click');
				}else{
					$('.item-container:first', '#tab-tapiceria').trigger('click');
				}
			}else{
				if( $('.item-container.active', '#tab-color').length > 0 && $('.item-container.active', '#tab-llantas').length > 0 ){
					$('.item-container.active', '#tab-color').trigger('click');
				}
			}
			
			if ( $(window).width() < 820) {
				$('.tab .tab-item').removeClass('active');
				$('.tab-data').removeClass('active');
				_href = $(this).attr('href');
				$( this  ).addClass('active');
				$( _href ).addClass('active');
			}else{
				$('.tab .tab-item').removeClass('active');
				$('.tab-data').removeClass('active');
				$( this ).addClass('active');
				$( $(this).attr('href') ).addClass('active');
			}


		});

		$('.item-container').on('click', function(){
			var _tab = $(this).parent();

			$('.item-container', _tab).removeClass('active');
			$( this ).addClass('active');
			
			if ($(window).width() < 820) {
				$( '.tab-data.active' ).toggleClass('active');
			}

			_caracteristicas = [];
			$('.item-container.active').each( function(){
				var _item = { 
							'name'  : $(this).parent().attr('data-name'),
							'value' : $('.item-label', this).text()
						   };
				_caracteristicas.push( _item );
			});
			if( $(this).hasClass('item-alone') ){
				var _src_img = $(this).children('.item-label').attr('data-src');
				if( _src_img.trim() != "" ){
					$('#imagen-resultado').attr('src', _src_img );
				}
			}else{
				_urlcolor = "";
				_urllanta = "";
				if( $('.item-container.active .item-label', '#tab-color').length > 0 ){
					_urlcolor = $('.item-container.active .item-label', '#tab-color').attr('data-src');
				}else{
					_urlcolor = $('#tab-color').attr('data-default');
				}
				if( $('.item-container.active .item-label', '#tab-llantas').length > 0 ){
					_urllanta = $('.item-container.active .item-label', '#tab-llantas').attr('data-src');
				}else{
					_urllanta = $('#tab-llantas').attr('data-default');
				}
				$('#imagen-resultado').attr('src', _urllanta + '/' + _urlcolor );
			}
			$('#caracteristicas-container').html( template( { 'caracteristica' : _caracteristicas } ) );
		});
	}

	$('.item-container:first', '#tab-color').trigger('click');
	$('.item-container:first', '#tab-llantas').trigger('click');

	if( $('#comparador-container').length > 0 ){

		function rgba(hex, alpha) {
		    var bigint = parseInt(hex, 16);
		    var r = (bigint >> 16) & 255;
		    var g = (bigint >> 8) & 255;
		    var b = bigint & 255;

		    return "rgba(" + r + "," + g + "," + b + "," + alpha + ")";
		}

		window.myRadar = null;

		if ($(window).width() < 820) {
			$('#canvas').attr('width', $(window).width() - 16 );
			$('#canvas').attr('height', $(window).width() - 16 );
		}else{
			$('#canvas').attr('width', 450 );
			$('#canvas').attr('height', 450 );		
		}

		$('.coches-list-label').on('click', function(){
			if ( $(window).width() < 820 ) { $('#coches-selector').toggle(); }
		});

		$(document).on('click', '#coches-xs .coche-item', function(){
			console.log( this );
			var _color = $(this).children('.color-item').attr('data-color') ;
			$('.color-item[data-color="' + _color + '"]', '#coches-selector').parent('li').trigger('click');
		});

		$('.close', '#coches-selector').on('click', function(){
			$('#coches-selector').hide();
		});
		$('.coche-item', '#coches-selector').on('click', function(){
			
			var _invoker = $(this).children('.item-label');

			$( _invoker ).toggleClass('active');
			$( _invoker ).siblings('.check').toggleClass('checked');

			config.data.datasets = [];
			$('#coches-xs').children().remove();

			$('.coche-item .item-label.active').each( function( i ){

				$('#coches-xs').prepend( $(this).parent('li').clone() );

				var _thisDataSet = {
				    label: $(this).text(),
				    borderColor: 		  rgba( $(this).siblings('.color-item').attr('data-color'), 0.8 ),
	                backgroundColor: 	  rgba( $(this).siblings('.color-item').attr('data-color'), 0 ),
	                pointBorderColor:     rgba( $(this).siblings('.color-item').attr('data-color'), 0.8 ),
	                pointBackgroundColor: rgba( $(this).siblings('.color-item').attr('data-color'), 0.5 ),
				    pointBorderWidth: 1,
				    data : $(this).siblings('.datos-stats').val().split(',')
				};

				config.data.datasets.push( _thisDataSet );

			});

			myRadar.update();

		});

		var config = {
		    type: 'radar',
		    data: {
		        labels: __labels,
		        datasets: []
		    },
		    options: {
		    	animation : false,
		    	responsive : true,
		        title: {
		            display: false
		        },
		        legend: {
                    display: false
                },
                label : {
                    font : {
                        color : "#fff"
                    }
                },
                scale: {
		          reverse: false,
		          pointLabels: {
                  	fontSize: 14,
                  	fontFamily : "'Frutiger-LightCn'",
                  	fontColor: "#4d4d4d"
                  },
		          ticks: {
		            beginAtZero: true,
		            min: 0,
		            max: __max,
		            fixedStepSize: 1,
		            stepSize: 1
		          }
		        }
		    }
		};
		window.onload = function() {
		    window.myRadar = new Chart( document.getElementById("canvas") , config);
		};
	}

});