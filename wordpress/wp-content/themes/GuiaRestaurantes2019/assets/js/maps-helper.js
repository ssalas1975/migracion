



function initGmapsSingle(lat, lng, title, web) {

    var myLatlng = { lat: lat, lng: lng };
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 18,
        center: myLatlng
    });

    var iconBase = '/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/img/icons/';
    var icons = {
        default: {
            url: iconBase + 'default.svg',
            scaledSize: new google.maps.Size(40, 40)
        }
    };


    var marker = new google.maps.Marker({
        position: myLatlng,
        map: map,
        icon: icons['default'],
        title: title
    });



    marker.addListener('click', function () {
        infowindow.open(map, marker);
    });


    var infowindow = new google.maps.InfoWindow({
        content: "<span><b>" + title + "</b><br />" + web + "</span>"
    });

}


function initGmapsLocalidad(posts) {

    var bounds = new google.maps.LatLngBounds();

    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 18
    });

   
    var iconBase = '/guia-restaurantes/wp-content/themes/GuiaRestaurantes2019/assets/img/icons/';
    var icons = {
        default: {
            url: iconBase + 'default.svg',
            scaledSize: new google.maps.Size(40, 40)
        }
    };



    posts.forEach(function (element) {

        var marker = new google.maps.Marker({
            position: { lat: parseFloat(element.lat), lng: parseFloat(element.lng) },
            map: map,
            icon: icons['default'],
            title: element.title
        });


        bounds.extend(marker.position);


        marker.addListener('click', function () {
            infowindow.open(map, marker);
        });


        var infowindow = new google.maps.InfoWindow({
            content: "<span><b>" + element.title + "</b><br />" + element.web + "<br /><a target='_parent' href='" + element.link+"'>Ver</a></span>"
        });


    });

    map.fitBounds(bounds);
}
