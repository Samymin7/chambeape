@extends('Partes.header')
@section('contenido')


<section class="container py-5">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1 class="fw-bold" style="color: #166534;">TRABAJADORES RECOMENDADOS</h1>
                <p class="text-muted">Comienza tu busqueda de tu futuro chambeador</p>
            
        
<!-- botones oficios -->

                      <a href="" type="button"class="btn btn-outline-primary btn-lg" >Niñeras</a>
                    <a href="" type="button" class="btn btn-outline-secondary btn-lg">Albañiles</a>
                    <a href="" type="button" class="btn btn-outline-success btn-lg">Carpinteros</a>
                    <a href="" type="button" class="btn btn-outline-danger btn-lg" >Cerrajeros</a>
                    <a href="" type="button" class="btn btn-outline-warning btn-lg">Cocineros</a>
                    <a href="" type="button" class="btn btn-outline-info btn-lg">Esp. Drywalls</a>
                    <a href="" type="button" class="btn btn-outline-dark btn-lg">Electricistas</a>
                    <a href="" type="button" class="btn btn-outline-primary btn-lg">Rep. de artefactos</a>
                    <a href="" type="button" class="btn btn-outline-secondary btn-lg">Gasfiteros</a>
                    <a href="" type="button" class="btn btn-outline-success btn-lg">Jardineros</v>
                    <a href="" type="button" class="btn btn-outline-danger btn-lg">Personal de limpieza</a>
                    <a href="" type="button" class="btn btn-outline-warning btn-lg">Pintores</a>
                    <a href="" type="button" class="btn btn-outline-info btn-lg ">Confeccionista</a>
                    <a href="" type="button" class="btn btn-outline-dark btn-lg ">Soldadores</a>
                    <a href="" type="button" class="btn btn-outline-primary btn-lg ">Volanteros</a>
                    <a href="" type="button" class="btn btn-outline-secondary btn-lg ">Estibadores</a>
                    <a href="" type="button" class="btn btn-outline-success btn-lg">Torneros</a>

    

             </div>
        </div>
</section>


<!-- categoria-->
<section class="container py-5">
        <div class="row">
         <div class="col-12 text-center mb-5">
          <div class="container-expand-lg text-center bg-verde-bosque py-4 rounded"> 
     <h1 class="fw-bold text-blanco">  NIÑERAS </h1> 
     
    </div>
    <div><p class="text-muted">AQUI VA LA DESCRIPCION DE LA CATEGORIA EJM: Aqui encontraras el personal que bsucas con experiencia en cuidado de niños</p></div>
  </div>
</div>

 <div class="row">

              <!-- card 1 con acordeon -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">AQUI NOMBRE DEL CHAMEBADOR</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start">
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapseOne" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">AQUI LLAMAR LOS SERVICIOS SELECCIONADOS COMO TEXTO CON COMAS</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">SI ES QUE TENEMOS HORARIOS DE DISPONIBILIDAD.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

 <!-- ---------------------------cards   2  con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Maria Hurtado</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsetwo" aria-expanded="false" aria-controls="flush-collapsetwo">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapsetwo" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

     <!-- ---------------------------cards  3 con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Maria Hurtado</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsetres" aria-expanded="false" aria-controls="flush-collapsetres">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapsetres" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>


     <!-- ---------------------------cards  4 con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Maria Hurtado</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseCuatro" aria-expanded="false" aria-controls="flush-collapseCuatro">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapseCuatro" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>


     <!-- ---------------------------cards  5 con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Maria Hurtado</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseCinco" aria-expanded="false" aria-controls="flush-collapseCinco">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapseCinco" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

     <!-- ---------------------------cards  6 con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Maria Hurtado</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Sobre mi:</h5>
                    <p class="card-text">descripcion...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeis" aria-expanded="false" aria-controls="flush-collapseSeis">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapseSeis" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        <div class="card">
                            <h5 class="card-header">QUE SERVICIOS OFREZCO</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>


                        <div class="card">
                            <h5 class="card-header">DISPONIBILIDAD</h5>
                            <div class="card-body">
                            <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                            </div>
                        </div>

                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTRATAL@ YA!!</h5>
                            <div class="row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Numero de contacto</h5>
                                            <p class="card-text">999 999 999</p>
                                            <a href="#" class="btn btn-success">Whatsapp</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Correo electronico</h5>
                                            <p class="card-text">123456@gmail.com</p>
                                            <a href="#" class="btn btn-primary">Escribeme ya</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>






        </div>
    </div>
</div>
<!--pruebita--->
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Mi Panel de Empleador</h2>
            
            
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCrearPublicacion">
                + Crear Nueva Publicación
            </button>

            <div id="lista-mis-publicaciones">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCrearPublicacion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Nueva Publicación de Trabajo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-crear-publicacion">
            @csrf <div class="mb-3">
                <label for="titulo" class="form-label">Título del Puesto</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="sueldo" class="form-label">Sueldo (S/.)</label>
                <input type="number" class="form-control" id="sueldo" name="sueldo" step="0.01" min="0" required>
            </div>
            <div class="mb-3">
                <label for="horario" class="form-label">Horario (Ej: L-V 9am-6pm)</label>
                <input type="text" class="form-control" id="horario" name="horario" required>
            </div>
            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select class="form-select" id="select-categorias-empleador" name="categoria_id" required>
                    <option value="">Cargando categorías...</option>
                </select>
            </div>
            <div id="error-crear-publicacion" class="alert alert-danger d-none"></div>
        </form>

        @include('Partes.mapas')
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btn-guardar-publicacion">Guardar Publicación</button>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('solicitudesAJAX/solicitud_crear_publicacion.js') }}"></script>

      </section>

@include('Partes.footer')





  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="{{ asset('solicitudesAJAX/solicitud_logout.js') }}" ></script>

</body>
</html>

@endsection