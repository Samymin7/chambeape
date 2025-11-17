// Variables principales
let mapa, marcador, circulo;
let centroZona = [-13.5171, -71.9786]; // Cusco
let estaBuscandoUbicacion = false;

// Inicializar coordenadas en el formulario
document.getElementById('latitud_zona').value = centroZona[0].toFixed(8);
document.getElementById('longitud_zona').value = centroZona[1].toFixed(8);

// Crear mapa
mapa = L.map('map', {
    zoomControl: true,
    attributionControl: true
}).setView(centroZona, 13);

// Capa base
const capaBase = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap',
    maxZoom: 19,
    minZoom: 3
}).addTo(mapa);

// MiniMapa
const capaMiniMapa = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
const controlMiniMapa = new L.Control.MiniMap(capaMiniMapa, {
    toggleDisplay: true,
    minimized: false,
    position: 'bottomleft',
    width: 150,
    height: 150,
    zoomLevelOffset: -5,
    aimingRectOptions: { color: '#2563eb', weight: 2 },
    shadowRectOptions: { color: '#000', weight: 1, opacity: 0, fillOpacity: 0 }
}).addTo(mapa);

// Icono del marcador
const iconoMarcador = L.divIcon({
    className: 'marcador-personalizado',
    html: `
        <div style="
            background: #2563eb; 
            width: 30px; 
            height: 30px; 
            border-radius: 50% 50% 50% 0; 
            transform: rotate(-45deg); 
            border: 3px solid white; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        ">
            <div style="
                transform: rotate(45deg); 
                width: 100%; 
                height: 100%; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                color: white; 
                font-size: 16px;
            ">📍</div>
        </div>`,
    iconSize: [30, 30],
    iconAnchor: [15, 30]
});

// Crear marcador
marcador = L.marker(centroZona, {
    draggable: true,
    icon: iconoMarcador
}).addTo(mapa);

marcador.bindPopup('<b>Centro de la zona</b><br>Arrastra para mover').openPopup();

// Crear círculo de cobertura
circulo = L.circle(centroZona, {
    color: document.getElementById('color_zona').value,
    fillColor: document.getElementById('color_zona').value,
    fillOpacity: 0.25,
    weight: 2,
    radius: 500
}).addTo(mapa);

// Eventos del marcador
marcador.on('dragstart', () => {
    mapa.closePopup();
});

marcador.on('drag', e => {
    let pos = e.target.getLatLng();
    actualizarCoordenadasZona(pos);
    circulo.setLatLng(pos);
});

marcador.on('dragend', e => {
    let pos = e.target.getLatLng();
    marcador.bindPopup('<b>Centro de la zona</b><br>Lat: ' + pos.lat.toFixed(6) + '<br>Lng: ' + pos.lng.toFixed(6)).openPopup();
});

// Click en el mapa
mapa.on('click', e => {
    marcador.setLatLng(e.latlng);
    circulo.setLatLng(e.latlng);
    actualizarCoordenadasZona(e.latlng);
    
    marcador.bindPopup('<b>Centro de la zona</b><br>Lat: ' + e.latlng.lat.toFixed(6) + '<br>Lng: ' + e.latlng.lng.toFixed(6)).openPopup();
});

// Slider de radio
document.getElementById('controlRadio').addEventListener('input', e => {
    let km = parseFloat(e.target.value);
    document.getElementById('valorRadio').textContent = km.toFixed(1);
    document.getElementById('radio_zona').value = km.toFixed(1);
    circulo.setRadius(km * 1000);
});

// Cambiar color del círculo
document.getElementById('color_zona').addEventListener('input', e => {
    const nuevoColor = e.target.value;
    circulo.setStyle({
        color: nuevoColor,
        fillColor: nuevoColor
    });
});

// Ajustar opacidad según zoom
mapa.on('zoomend', () => {
    let z = mapa.getZoom();
    let opacidad = z > 14 ? 0.35 : z > 10 ? 0.25 : 0.15;
    circulo.setStyle({ fillOpacity: opacidad });
});

// Distancia del mouse al centro
mapa.on('mousemove', e => {
    let distanciaKm = mapa.distance(marcador.getLatLng(), e.latlng) / 1000;
    document.getElementById('distanciaCentro').textContent = distanciaKm.toFixed(2) + " km";
});

// Función para actualizar coordenadas en el formulario
function actualizarCoordenadasZona(latlng) {
    document.getElementById('latitud_zona').value = latlng.lat.toFixed(8);
    document.getElementById('longitud_zona').value = latlng.lng.toFixed(8);
}

// Geolocalización
function centrarEnMiUbicacion() {
    if (estaBuscandoUbicacion) return;
    
    estaBuscandoUbicacion = true;
    document.getElementById('capaCargando').style.display = 'flex';
    
    mapa.locate({
        setView: true,
        maxZoom: 16,
        timeout: 10000,
        enableHighAccuracy: true
    });
}

mapa.on('locationfound', e => {
    estaBuscandoUbicacion = false;
    document.getElementById('capaCargando').style.display = 'none';
    
    marcador.setLatLng(e.latlng);
    circulo.setLatLng(e.latlng);
    actualizarCoordenadasZona(e.latlng);
    
    // Mostrar precisión
    L.circle(e.latlng, {
        radius: e.accuracy,
        color: '#10b981',
        fillColor: '#10b981',
        fillOpacity: 0.1,
        weight: 1
    }).addTo(mapa).bindPopup('Precisión: ±' + Math.round(e.accuracy) + ' metros').openPopup();
    
    marcador.bindPopup('<b>Tu ubicación</b><br>Precisión: ±' + Math.round(e.accuracy) + 'm').openPopup();
});

mapa.on('locationerror', e => {
    estaBuscandoUbicacion = false;
    document.getElementById('capaCargando').style.display = 'none';
    alert('No se pudo obtener tu ubicación. Por favor, verifica los permisos del navegador.');
});

// Validación del formulario
document.getElementById('formularioZona').addEventListener('submit', e => {
    const nombre = document.getElementById('nombre_zona').value.trim();
    if (!nombre) {
        e.preventDefault();
        alert('Por favor, ingresa un nombre para la zona');
        return;
    }
});

// Control de zoom
mapa.zoomControl.setPosition('topright');

// Ajuste cuando se abre un modal 
document.getElementById('modalCrearPublicacion')?.addEventListener('shown.bs.modal', function () {
    setTimeout(() => {
        mapa.invalidateSize();
        if (typeof controlMiniMapa !== 'undefined' && controlMiniMapa._miniMap) {
            controlMiniMapa._miniMap.invalidateSize();
            controlMiniMapa._miniMap.setView(mapa.getCenter(), Math.max(0, mapa.getZoom() + controlMiniMapa.options.zoomLevelOffset));
        }
        mapa.setView(marcador.getLatLng(), mapa.getZoom());
    }, 250);
});
