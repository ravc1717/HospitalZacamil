<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema Inteligente de Emergencias Médicas</title>

<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

html,body{
    margin:0;
    padding:0;
}

#map{
    width:100%;
    height:100vh;
}

.panel{
    position:absolute;
    top:10px;
    left:10px;
    z-index:9999;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.3);
    width:320px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    width:100%;
    padding:10px;
    background:#198754;
    color:white;
    border:none;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="panel">

<h3>🚑 Emergencia Médica</h3>

<input
type="text"
id="direccion"
placeholder="Ejemplo: Santa Tecla">

<button onclick="buscarEmergencia()">
Solicitar Ambulancia
</button>

<br><br>

<div id="estado">
Esperando solicitud...
</div>

</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

const hospitalLat = 13.7197;
const hospitalLng = -89.2025;

const map = L.map('map')
.setView([hospitalLat,hospitalLng],13);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'
).addTo(map);

const hospital = L.marker(
[hospitalLat,hospitalLng]
).addTo(map);

hospital.bindPopup(
'🏥 Hospital Zacamil'
);

let ambulanciaMarker = null;
let pacienteMarker = null;
let ruta = null;

async function buscarEmergencia(){

    const direccion =
    document.getElementById(
        'direccion'
    ).value;

    if(!direccion){

        alert(
            'Ingrese una dirección'
        );

        return;
    }

    document.getElementById(
        'estado'
    ).innerHTML =
    '🔎 Buscando dirección...';

    const respuesta =
    await fetch(
`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(direccion+', El Salvador')}`
    );

    const datos =
    await respuesta.json();

    if(datos.length===0){

        alert(
            'Dirección no encontrada'
        );

        return;
    }

    const destinoLat =
    parseFloat(datos[0].lat);

    const destinoLng =
    parseFloat(datos[0].lon);

    if(pacienteMarker){

        map.removeLayer(
            pacienteMarker
        );

    }

    if(ambulanciaMarker){

        map.removeLayer(
            ambulanciaMarker
        );

    }

    if(ruta){

        map.removeLayer(
            ruta
        );

    }

    pacienteMarker =
    L.marker(
        [destinoLat,destinoLng]
    ).addTo(map);

    ambulanciaMarker =
    L.marker(
        [hospitalLat,hospitalLng]
    ).addTo(map);

    ruta =
    L.polyline([
        [hospitalLat,hospitalLng],
        [destinoLat,destinoLng]
    ],{
        color:'red'
    }).addTo(map);

    map.fitBounds(
        ruta.getBounds()
    );

    document.getElementById(
        'estado'
    ).innerHTML =
    '🚑 Ambulancia en camino';

    moverAmbulancia(
        destinoLat,
        destinoLng
    );

}

function moverAmbulancia(
destinoLat,
destinoLng
){

    let lat = hospitalLat;
    let lng = hospitalLng;

    const viaje =
    setInterval(()=>{

        lat +=
        (destinoLat-lat)*0.02;

        lng +=
        (destinoLng-lng)*0.02;

        ambulanciaMarker.setLatLng(
            [lat,lng]
        );

        if(
            Math.abs(
                lat-destinoLat
            ) < 0.0004
        ){

            clearInterval(
                viaje
            );

            document.getElementById(
                'estado'
            ).innerHTML =
            '✅ Ambulancia llegó';

        }

    },100);

}

</script>

</body>
</html>