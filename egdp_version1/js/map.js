// Initialize and add the map
function initMap() {
  // The location of Uluru
  const uluru = { lat: 6.6927, lng: 3.2365 };
  // The map, centered at Uluru
  const map = new google.maps.Map(document.getElementById("map"), {
    zoom: 8,
    center: uluru,
  });

//listen for click on map
google.maps.event.addListener(map, 'click',
function(event){
  //Add marker
  addMarker({coords:event.latLng});
});

  /*
  // The marker, positioned at Uluru
  const marker = new google.maps.Marker({
    position: uluru,
    map: map,
    icon:'image/map_icon.jpg'
  });
  
  const infoWindow = new google.maps.InfoWindow({
    content:"<h1>Easy Garment and De'Couture Place</h1>"
  });
  marker.addListener('click', function(){
    infoWindow.open(map, marker);
  });
*/

//Array of makrkers
const markers = [
  { 
    coords:{ lat: 6.6927, lng: 3.2365 },
    iconImage:'image/map_icon.jpg',
    content:"<h1>Easy Garment and De'Couture Place Ota</h1>"
  },
  {coords:{ lat: 6.5563, lng: 3.3879 },
  iconImage:'image/map_icon.jpg',
  content:"<h1>Easy Garment and De'Couture Place Lagos</h1>"
},
{coords:{ lat: 7.3775, lng: 3.9470 },
  iconImage:'image/map_icon.jpg',
  content:"<h1>Easy Garment and De'Couture Place Ibadan</h1>"
}
];
//loop through markers
for(var i= 0; i< markers.length; i++){
  addMarker(markers[i]);
}
/*
addMarker({ 
  coords:{ lat: 6.6927, lng: 3.2365 },
  iconImage:'image/map_icon.jpg',
  content:"<h1>Easy Garment and De'Couture Place Ota</h1>"
});
addMarker({coords:{ lat: 6.5563, lng: 3.3879 },
  iconImage:'image/map_icon.jpg',
  content:"<h1>Easy Garment and De'Couture Place Lagos</h1>"
});
addMarker({coords:{ lat: 7.3775, lng: 3.9470 },
  iconImage:'image/map_icon.jpg',
  content:"<h1>Easy Garment and De'Couture Place Ibadan</h1>"
});
*/


function addMarker(props){
  const marker = new google.maps.Marker({
    position: props.coords,
    map: map,
    //icon:props.iconImage

  });
  
  //check for custom icon
  if(props.iconImage){
    //set icon image
    marker.setIcon(props.iconImage);
  }

  //check for content
  if(props.content){
    //set content
    
  const infoWindow = new google.maps.InfoWindow({
    content:props.content
  });
  marker.addListener('click', function(){
    infoWindow.open(map, marker);
  });
  }
}
}

window.initMap = initMap;