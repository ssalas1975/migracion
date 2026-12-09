loadScript(
  "https://maps.googleapis.com/maps/api/js?key=" +
    WPSalsaChilesBack.apikey +
    "&libraries=places"
);

let lastPlaceId = false;

let fields = [
  { name: "localidad", id: "62f6148bcefd3", gmapfields: ["city"] },
  {
    name: "direccion",
    id: "62f614efcefd5",
    gmapfields: ["street_name", "street_number", "post_code"],
  },
  { name: "provincia", id: "62f614cfcefd4", gmapfields: ["state"] },
];

let placeFields = [
  {
    name: "telefono",
    id: "62f614f6cefd6",
    gmapfields: ["formatted_phone_number"],
  },
  { name: "web", id: "62f614fecefd7", gmapfields: ["website"] },
];

let provinciaField = { name: "provincia", id: "62f614cfcefd4" };

jQuery(document).ready(function () {
  let addressField = jQuery("input[name*='field_632c16c4cf1e8']");
  if (addressField) {
    addressField.on("change", function () {
      let jsonData = JSON.parse(addressField.val());

      if (jsonData && lastPlaceId != jsonData.place_id) {
        if (
          confirm(
            "¿Desea rellenar los campos disponibles con los datos de Google Maps?"
          )
        ) {
          lastPlaceId = jsonData.place_id;
          fillGmapsDataForm(jsonData);
        }
      }
    });
  }
});

function fillGmapsDataForm(googleMapsData) {
  loadPlace(googleMapsData.place_id);
  fields.forEach((field) => {
    jQuery("#acf-field_" + field.id).val(
      getGoogleFieldsValues(googleMapsData, field.gmapfields)
    );
  });
}

function fillGmapsPlaceForm(placeData) {
  placeFields.forEach((field) => {
    jQuery("#acf-field_" + field.id).val(
      getGoogleFieldsValues(placeData, field.gmapfields)
    );
  });

  //Ñapa provincia
  let provinciaAddressComponent = placeData.address_components.find((ac) =>
    ac.types.find((t) => t == "administrative_area_level_2")
  );
  if (provinciaAddressComponent) {
    jQuery("#acf-field_" + provinciaField.id).val(
      provinciaAddressComponent.long_name
    );
  }
}

function getGoogleFieldsValues(googleMapsData, fields) {
  let values = [];
  fields.forEach((field) => {
    values.push(googleMapsData[field]);
  });
  return values.join(",");
}

async function loadPlace(place_id) {
  var request = {
    placeId: place_id,
  };

  map = new google.maps.Map(document.createElement("div"), { zoom: 15 });

  service = new google.maps.places.PlacesService(map);
  service.getDetails(request, callback);
}

function callback(place, status) {
  console.log(place);
  if (status == google.maps.places.PlacesServiceStatus.OK) {
    fillGmapsPlaceForm(place);
  }
}

function loadScript(src) {
  return new Promise(function (resolve, reject) {
    var s;
    s = document.createElement("script");
    s.src = src;
    s.onload = resolve;
    s.onerror = reject;
    document.head.appendChild(s);
  });
}
