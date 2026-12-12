<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema Inteligente de Emergencias Médicas</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>

html,body{
    margin:0;
    padding:0;
    font-family:Arial;
}

#map{
    height:100vh;
}

.panel{
    position:absolute;
    top:10px;
    left:10px;
    z-index:9999;
    width:320px;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,.3);
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:#198754;
    color:white;
    border:none;
    cursor:pointer;
}

#estado{
    margin-top:10px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="panel">

<h3>🚑 Sistema de Emergencias</h3>

<input
type="text"
id="nombre"
placeholder="Nombre del paciente">

<input
type="text"
id="direccion"
placeholder="Ejemplo: Mejicanos">

<button onclick="buscarEmergencia()">
Solicitar Ambulancia
</button>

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
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
attribution:'© OpenStreetMap'
}
).addTo(map);

const hospitalIcon = L.icon({
iconUrl:'/images/hospital.png',
iconSize:[70,70]
});

const ambulanciaIcon = L.icon({
iconUrl:'/images/ambulancia.png',
iconSize:[60,60]
});

const ambulanciaRetorno = L.icon({
iconUrl:'/images/ambulancia1.png',
iconSize:[60,60]
});

const pacienteIcon = L.icon({
iconUrl:'/images/paciente.png',
iconSize:[60,60]
});

const camillaIcon = L.icon({
iconUrl:'/images/camilla.png',
iconSize:[60,60]
});

L.marker(
[hospitalLat,hospitalLng],
{icon:hospitalIcon}
).addTo(map)
.bindPopup("🏥 Hospital Zacamil");

let ambulancia;
let paciente;
let camilla;
let ruta;

async function buscarEmergencia(){

    const nombre =
    document.getElementById('nombre').value;

    const direccion =
    document.getElementById('direccion').value;

    if(nombre===""){
        alert("Ingrese nombre");
        return;
    }

    if(direccion===""){
        alert("Ingrese dirección");
        return;
    }

    document.getElementById('estado').innerHTML =
    "🔎 Buscando ubicación...";

    const respuesta =
    await fetch(
`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(direccion+', El Salvador')}`
    );

    const datos =
    await respuesta.json();

    if(datos.length===0){

        alert("Ubicación no encontrada");

        return;
    }

    const lat =
    parseFloat(datos[0].lat);

    const lng =
    parseFloat(datos[0].lon);

    iniciarSimulacion(
        nombre,
        direccion,
        lat,
        lng
    );

}

function iniciarSimulacion(
nombre,
direccion,
destinoLat,
destinoLng
){

    if(paciente){
        map.removeLayer(paciente);
    }

    if(ambulancia){
        map.removeLayer(ambulancia);
    }

    if(camilla){
        map.removeLayer(camilla);
    }

    if(ruta){
        map.removeLayer(ruta);
    }

    paciente =
    L.marker(
        [destinoLat,destinoLng],
        {icon:pacienteIcon}
    ).addTo(map)
    .bindPopup("📍 "+nombre);

    ambulancia =
    L.marker(
        [hospitalLat,hospitalLng],
        {icon:ambulanciaIcon}
    ).addTo(map);

    ruta =
    L.polyline([
        [hospitalLat,hospitalLng],
        [destinoLat,destinoLng]
    ],{
        color:'red',
        weight:5
    }).addTo(map);

    map.fitBounds(
        ruta.getBounds()
    );

    document.getElementById('estado').innerHTML =
    "🚑 Ambulancia en camino";

    let lat = hospitalLat;
    let lng = hospitalLng;

    const ida = setInterval(()=>{

        lat +=
        (destinoLat-lat)*0.02;

        lng +=
        (destinoLng-lng)*0.02;

        ambulancia.setLatLng(
            [lat,lng]
        );

        if(
            Math.abs(lat-destinoLat)<0.0004
        ){

            clearInterval(ida);

            map.removeLayer(
                paciente
            );

            camilla =
            L.marker(
                [destinoLat,destinoLng],
                {icon:camillaIcon}
            ).addTo(map)
            .bindPopup(
                "🛏️ "+nombre
            );

            document.getElementById('estado').innerHTML =
            "🛏️ Atendiendo a "+nombre;

            setTimeout(()=>{

                map.removeLayer(
                    camilla
                );

                ambulancia.setIcon(
                    ambulanciaRetorno
                );

                regresar(
                    nombre,
                    destinoLat,
                    destinoLng
                );

            },3000);

        }

    },100);

}

function regresar(
nombre,
latInicial,
lngInicial
){

    let lat = latInicial;
    let lng = lngInicial;

    document.getElementById('estado').innerHTML =
    "🚑 Regresando al Hospital Zacamil";

    const vuelta =
    setInterval(()=>{

        lat +=
        (hospitalLat-lat)*0.01;

        lng +=
        (hospitalLng-lng)*0.01;

        ambulancia.setLatLng(
            [lat,lng]
        );

        if(
            Math.abs(lat-hospitalLat)<0.0004
        ){

            clearInterval(vuelta);

            document.getElementById('estado').innerHTML =
            "✅ "+nombre+" llegó al Hospital Zacamil";

        }

    },100);

}

</script>

</body>
</html>