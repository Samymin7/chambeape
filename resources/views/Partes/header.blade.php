<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}"> <!-- Favicon -->
    <!--Leaflet-->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-minimap/dist/Control.MiniMap.min.css"/>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="{{ asset('estilosCSS/estilos_bienvenida_root.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-minimap/dist/Control.MiniMap.min.js"></script>
    <title>CHAMBEA PE</title>
</head>
<body>
    @if(!session()->has('usuario_id')) 
    {{-- Si no hay sesion activa, se redirige a la vista bienvenida --}}
    <script src="{{ asset('Scripts/scripts_sesion.js') }}" ></script>
    @endif
    
    <!-- Navegador -->
    <header>

        <nav class="navbar fixed-top navbar-expand-lg bg-verde-bosque">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="img/logo.png" alt="Logo" width="50" height="50" class="d-inline-block me-2">
                    <span class="text-blanco fw-bold" style="font-size: 30px;">CHAMBEA PE</span>
                </a>
                @if(session('rol_usuario') && session('nombres'))
                    <span class="text-blanco fw-bold" style="font-size: 20px;">
                        {{ session('nombres') }} → {{ ucfirst(session('rol_usuario')) }}
                    </span>
                @endif

                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end bg-verde-bosque" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link active text-blanco" style="font-size: 20px;" href="#"><i class="fa fa-home" aria-hidden="true"></i> Inicio</a>
                            </li>

                            
                            @if(!session()->has('usuario_id'))
                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link text-blanco" style="font-size: 20px;" href="#categorias"><i class="fas fa-th"></i> Categorías</a>
                            </li>
                            <li class="nav-item dropdown border border-light rounded px-0 mx-2">
                                <a class="nav-link dropdown-toggle text-blanco" style="font-size: 20px;" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Ya tienes cuenta?
                                </a>
                                <ul class="dropdown-menu bg-verde-bosque">
                                    
                                    <li><a class="dropdown-item text-blanco" style="font-size: 20px;" href="formulario-login"><i class="fa fa-sign-in" aria-hidden="true"></i> Iniciar sesion</a></li>
                                    <li><a class="dropdown-item text-blanco" style="font-size: 20px;" href="formulario-registro"><i class="fa fa-registered" aria-hidden="true"></i> Crea nueva cuenta</a></li>
                                    
                                </ul>
                            </li>
                            @else
                            
                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link text-blanco" style="font-size: 20px; cursor: pointer;" id="perfil_usuario" ><i class="fa fa-user" aria-hidden="true"></i> Mi perfil</a>
                            </li>
                            
                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link text-blanco" style="font-size: 20px; cursor: pointer;" id="postulaciones_usuario" ><i class="fa fa-list-alt" aria-hidden="true"></i> Mis postulaciones</a>
                            </li>
                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link text-blanco" style="font-size: 20px; cursor: pointer;" id="boton_salidor" ><i class="fa fa-sign-out" aria-hidden="true"></i> Cerrar sesión</a>
                            </li>
                            <li class="nav-item border border-light rounded px-0 mx-2">
                                <a class="nav-link text-blanco" style="font-size: 20px; cursor: pointer;" id="boton_noti" ><i class="fa fa-bell" aria-hidden="true"></i></a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>
        <br>  
        <br>
    <dialog id="modal_notificaciones">
        <div >
            <button class="btn-close cerrador_modal" id="cerrar_noti"></button>
            <h5>Notificaciones</h5>
            
            <hr>
            <div id="contenido_notificaciones">
                <p>No hay nuevas notificaciones.</p>
            </div>
        </div>
    </dialog>
    <dialog id="modal_perfil" class="modal-perfil">
        
        <div class="contenido-modal">
            <button class="boton-cerrar cerrador_modal" id="cerrar_perfil">&times;</button>
            <h5 class="titulo-modal">Mi Perfil</h5>
            <hr>

            <form id="formulario_perfil" class="formulario-perfil">
                <div class="seccion-foto">
                    <img src="" alt="Foto de perfil" class="foto-perfil" id="foto_perfil">
                    <input type="file" id="input_foto" class="input-foto" accept="image/*">
                </div>

                <div class="seccion-campos">
                    <div class="campo">
                        <label for="nombres">Nombres</label>
                        <input type="text" id="nombres" name="nombres" value="Juan Carlos">
                    </div>

                    <div class="campo">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="Pérez Gómez">
                    </div>

                    <div class="campo">
                        <label for="contraseña">Contraseña</label>
                        <input type="password" id="contraseña" name="contraseña" value="12345678">
                    </div>

                    <div class="campo">
                        <label for="celular">Celular</label>
                        <input type="number" id="celular" name="celular" value="987654321">
                    </div>

                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" value="juanperez@example.com">
                    </div>

                    <div class="campo">
                        <label for="rol_usuario">Rol de usuario</label>
                        <input type="text" id="rol_usuario" name="rol_usuario" value="Voluntario" readonly>
                    </div>

                    <div class="campo">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="1999-08-15">
                    </div>

                    <div class="campo">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3">Apasionado por ayudar en proyectos comunitarios y ambientales.</textarea>
                    </div>
                </div>

                <div class="acciones">
                    <button type="submit" class="boton-guardar">Guardar</button>
                </div>
            </form>
        </div>
        <!-- HTML -->
        <div class="row">
            <div class="col-12 col-lg-6">

                <button onclick="centrarEnMiUbicacion1()" class="btn-ubicacion w-100">
                    Usar mi ubicación actual
                </button>

                <div class="tarjeta-mapa">
                    <div class="tarjeta-mapa-encabezado">
                        <h5>Mapa gosu y yo tambien</h5>
                        <p>Haz clic en el mapa o arrastra el marcador para establecer el centro de la zona</p>
                    </div>

                    <div style="position: relative;">
                        <div class="capa-cargando" id="capaCargando1">
                            <div class="cargador"></div>
                        </div>

                        <div class="panel-informacion">
                            <div class="etiqueta">Distancia al centro</div>
                            <div class="valor" id="distanciaCentro1">0.00 km</div>
                        </div>

                        <div id="map1"></div>
                    </div>

                    <div class="control-rango">
                        <div class="control-rango-encabezado">
                            <span>Radio de cobertura</span>
                            <span class="control-rango-valor"><span id="valorRadio1">5.0</span> km</span>
                        </div>

                        <input type="range" class="form-range" id="controlRadio1" 
                            min="0.5" max="50" step="0.5" value="0.5">

                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">0.5 km</small>
                            <small class="text-muted">50 km</small>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-12 col-lg-6">
                <div class="tarjeta-formulario">
                    <div class="tarjeta-formulario-encabezado">
                        <h5>Datos de la Zona</h5>
                    </div>

                    <div class="tarjeta-formulario-cuerpo">

                        <form id="formularioZona1">

                            <div class="mb-3">
                                <label for="nombre_zona1" class="form-label">Nombre de la zona *</label>
                                <input type="text" class="form-control" id="nombre_zona1" 
                                    name="nombre_zona1" placeholder="Ej: Centro Histórico" required>
                            </div>

                            <div class="mb-3">
                                <label for="latitud_zona1" class="form-label">Latitud *</label>
                                <input type="text" class="form-control" id="latitud_zona1" 
                                    name="latitud_zona1" readonly required>
                            </div>

                            <div class="mb-3">
                                <label for="longitud_zona1" class="form-label">Longitud *</label>
                                <input type="text" class="form-control" id="longitud_zona1" 
                                    name="longitud_zona1" readonly required>
                            </div>

                            <div class="mb-3">
                                <label for="radio_zona1" class="form-label">Radio (km) *</label>
                                <input type="number" class="form-control" id="radio_zona1" 
                                    name="radio_zona1" value="0.5" step="0.1" readonly required>
                            </div>

                            <div class="mb-3">
                                <label for="color_zona1" class="form-label">Color de la zona *</label>
                                <input type="color" class="form-control form-control-color w-100" 
                                    id="color_zona1" name="color_zona1" value="#2563eb">
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="zona_activa1" 
                                    name="zona_activa1" value="1" checked>
                                <label class="form-check-label" for="zona_activa1">
                                    Zona activa
                                </label>
                            </div>

                            <button type="button" class="btn-guardar w-100">
                                Guardar Zona
                            </button>

                        </form>

                    </div>
                </div>
            </div>

        </div>

        <script>
            // Variables principales
            let mapa1, marcador1, circulo1;
            let centroZona1 = [-13.5171, -71.9786]; // Cusco
            let estaBuscandoUbicacion1 = false;

            // Inicializar coordenadas en el formulario
            document.getElementById('latitud_zona1').value = centroZona1[0].toFixed(8);
            document.getElementById('longitud_zona1').value = centroZona1[1].toFixed(8);

            // Crear mapa
            mapa1 = L.map('map1', {
                zoomControl: true,
                attributionControl: true
            }).setView(centroZona1, 13);

            // Capa base
            const capaBase1 = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap',
                maxZoom: 19,
                minZoom: 3
            }).addTo(mapa1);

            // MiniMapa
            const capaMiniMapa1 = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
            const controlMiniMapa1 = new L.Control.MiniMap(capaMiniMapa1, {
                toggleDisplay: true,
                minimized: false,
                position: 'bottomleft',
                width: 150,
                height: 150,
                zoomLevelOffset: -5,
                aimingRectOptions: { color: '#2563eb', weight: 2 },
                shadowRectOptions: { color: '#000', weight: 1, opacity: 0, fillOpacity: 0 }
            }).addTo(mapa1);

            // Icono del marcador
            const iconoMarcador1 = L.divIcon({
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
            marcador1 = L.marker(centroZona1, {
                draggable: true,
                icon: iconoMarcador1
            }).addTo(mapa1);

            marcador1.bindPopup('<b>Centro de la zona</b><br>Arrastra para mover').openPopup();

            // Crear círculo de cobertura
            circulo1 = L.circle(centroZona1, {
                color: document.getElementById('color_zona1').value,
                fillColor: document.getElementById('color_zona1').value,
                fillOpacity: 0.25,
                weight: 2,
                radius: 500
            }).addTo(mapa1);

            // Eventos del marcador
            marcador1.on('dragstart', () => {
                mapa1.closePopup();
            });

            marcador1.on('drag', e => {
                let pos1 = e.target.getLatLng();
                actualizarCoordenadasZona1(pos1);
                circulo1.setLatLng(pos1);
            });

            marcador1.on('dragend', e => {
                let pos1 = e.target.getLatLng();
                marcador1.bindPopup('<b>Centro de la zona</b><br>Lat: ' + pos1.lat.toFixed(6) + '<br>Lng: ' + pos1.lng.toFixed(6)).openPopup();
            });

            // Click en el mapa
            mapa1.on('click', e => {
                marcador1.setLatLng(e.latlng);
                circulo1.setLatLng(e.latlng);
                actualizarCoordenadasZona1(e.latlng);
                
                marcador1.bindPopup('<b>Centro de la zona</b><br>Lat: ' + e.latlng.lat.toFixed(6) + '<br>Lng: ' + e.latlng.lng.toFixed(6)).openPopup();
            });

            // Slider de radio
            document.getElementById('controlRadio1').addEventListener('input', e => {
                let km1 = parseFloat(e.target.value);
                document.getElementById('valorRadio1').textContent = km1.toFixed(1);
                document.getElementById('radio_zona1').value = km1.toFixed(1);
                circulo1.setRadius(km1 * 1000);
            });

            // Cambiar color del círculo
            document.getElementById('color_zona1').addEventListener('input', e => {
                const nuevoColor1 = e.target.value;
                circulo1.setStyle({
                    color: nuevoColor1,
                    fillColor: nuevoColor1
                });
            });

            // Ajustar opacidad según zoom
            mapa1.on('zoomend', () => {
                let z1 = mapa1.getZoom();
                let opacidad1 = z1 > 14 ? 0.35 : z1 > 10 ? 0.25 : 0.15;
                circulo1.setStyle({ fillOpacity: opacidad1 });
            });

            // Distancia del mouse al centro
            mapa1.on('mousemove', e => {
                let distanciaKm1 = mapa1.distance(marcador1.getLatLng(), e.latlng) / 1000;
                document.getElementById('distanciaCentro1').textContent = distanciaKm1.toFixed(2) + " km";
            });

            // Función para actualizar coordenadas en el formulario
            function actualizarCoordenadasZona1(latlng1) {
                document.getElementById('latitud_zona1').value = latlng1.lat.toFixed(8);
                document.getElementById('longitud_zona1').value = latlng1.lng.toFixed(8);
            }

            // Geolocalización
            function centrarEnMiUbicacion1() {
                if (estaBuscandoUbicacion1) return;
                
                estaBuscandoUbicacion1 = true;
                document.getElementById('capaCargando1').style.display = 'flex';
                
                mapa1.locate({
                    setView: true,
                    maxZoom: 16,
                    timeout: 10000,
                    enableHighAccuracy: true
                });
            }

            mapa1.on('locationfound', e => {
                estaBuscandoUbicacion1 = false;
                document.getElementById('capaCargando1').style.display = 'none';
                
                marcador1.setLatLng(e.latlng);
                circulo1.setLatLng(e.latlng);
                actualizarCoordenadasZona1(e.latlng);
                
                // Mostrar precisión
                L.circle(e.latlng, {
                    radius: e.accuracy,
                    color: '#10b981',
                    fillColor: '#10b981',
                    fillOpacity: 0.1,
                    weight: 1
                }).addTo(mapa1).bindPopup('Precisión: ±' + Math.round(e.accuracy) + ' metros').openPopup();
                
                marcador1.bindPopup('<b>Tu ubicación</b><br>Precisión: ±' + Math.round(e.accuracy) + 'm').openPopup();
            });

            mapa1.on('locationerror', e => {
                estaBuscandoUbicacion1 = false;
                document.getElementById('capaCargando1').style.display = 'none';
                alert('No se pudo obtener tu ubicación. Por favor, verifica los permisos del navegador.');
            });

            // Validación del formulario
            document.getElementById('formularioZona1').addEventListener('submit', e => {
                const nombre1 = document.getElementById('nombre_zona1').value.trim();
                if (!nombre1) {
                    e.preventDefault();
                    alert('Por favor, ingresa un nombre para la zona');
                    return;
                }
            });

            // Control de zoom
            mapa1.zoomControl.setPosition('topright');

            // Ajuste cuando se abre un modal 
            // Ajuste cuando se abre el dialog
            const dialogPerfil = document.getElementById('modal_perfil');

            if (dialogPerfil) {
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.attributeName === 'open') {
                            if (dialogPerfil.hasAttribute('open')) {
                                setTimeout(() => {
                                    mapa1.invalidateSize();
                                    if (typeof controlMiniMapa1 !== 'undefined' && controlMiniMapa1._miniMap) {
                                        controlMiniMapa1._miniMap.invalidateSize();
                                        controlMiniMapa1._miniMap.setView(mapa1.getCenter(), Math.max(0, mapa1.getZoom() + controlMiniMapa1.options.zoomLevelOffset));
                                    }
                                    mapa1.setView(marcador1.getLatLng(), mapa1.getZoom());
                                }, 250);
                            }
                        }
                    });
                });
                
                observer.observe(dialogPerfil, { attributes: true });
            }
        </script>
        
        
    </dialog>


    <script src="{{ asset('Scripts/scripts_globales.js') }}" ></script>
    
        @yield('contenido')
