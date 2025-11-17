<div class="row">
    <div class="col-12 col-lg-6">

        <button onclick="centrarEnMiUbicacion()" class="btn-ubicacion w-100">
             Usar mi ubicación actual
        </button>

        <div class="tarjeta-mapa">
            <div class="tarjeta-mapa-encabezado">
                <h5>Mapa gosu y yo tambien</h5>
                <p>Haz clic en el mapa o arrastra el marcador para establecer el centro de la zona</p>
            </div>

            <div style="position: relative;">
                <div class="capa-cargando" id="capaCargando">
                    <div class="cargador"></div>
                </div>

                <div class="panel-informacion">
                    <div class="etiqueta">Distancia al centro</div>
                    <div class="valor" id="distanciaCentro">0.00 km</div>
                </div>

                <div id="map"></div>
            </div>

            <div class="control-rango">
                <div class="control-rango-encabezado">
                    <span>Radio de cobertura</span>
                    <span class="control-rango-valor"><span id="valorRadio">5.0</span> km</span>
                </div>

                <input type="range" class="form-range" id="controlRadio" 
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

                <form id="formularioZona">

                    <div class="mb-3">
                        <label for="nombre_zona" class="form-label">Nombre de la zona *</label>
                        <input type="text" class="form-control" id="nombre_zona" 
                               name="nombre_zona" placeholder="Ej: Centro Histórico" required>
                    </div>

                    <div class="mb-3">
                        <label for="latitud_zona" class="form-label">Latitud *</label>
                        <input type="text" class="form-control" id="latitud_zona" 
                               name="latitud_zona" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="longitud_zona" class="form-label">Longitud *</label>
                        <input type="text" class="form-control" id="longitud_zona" 
                               name="longitud_zona" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="radio_zona" class="form-label">Radio (km) *</label>
                        <input type="number" class="form-control" id="radio_zona" 
                               name="radio_zona" value="0.5" step="0.1" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="color_zona" class="form-label">Color de la zona *</label>
                        <input type="color" class="form-control form-control-color w-100" 
                               id="color_zona" name="color_zona" value="#2563eb">
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="zona_activa" 
                               name="zona_activa" value="1" checked>
                        <label class="form-check-label" for="zona_activa">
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

