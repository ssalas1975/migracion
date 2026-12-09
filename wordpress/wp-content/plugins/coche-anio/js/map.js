function initGmapsSingle(lat, lng, title, web) {
 
  var myLatlng = { lat: lat, lng: lng };
  var map = new google.maps.Map(document.getElementById("map"), {
    zoom: 18,
    center: myLatlng,
  });


}
