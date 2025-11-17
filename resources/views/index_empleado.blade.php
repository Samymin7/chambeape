

@extends('Partes.header')
@section('contenido')

@include('Partes.footer')
    <script src="{{ asset('solicitudesAJAX/solicitud_logout.js') }}" ></script>

<section class="container py-5">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1 class="fw-bold" style="color: #166534;">CHAMBAS EN LINEA</h1>
                <p class="text-muted">Busca tu proxima chamba</p>
            
        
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

 <div class="row">

              <!-- card 1 con acordeon -->
    

       

 <!-- ---------------------------cards   1  de propuesta de trabajo  con acordeon -------------------------- -->
    <div class="card card-worker h-100">
        <div class="card-header card-header-custom text-center">
            <i class="fas fa-user-tie fa-2x mb-2"></i>
            <h5 class="worker-name mb-0">Se solicita niñera para cuidar dos niños</h5>
        </div>
        <div class="card-body">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="img/crp1.jpg" class="img-fluid rounded-start" >
                </div>
                <div class="col-md-8">
                    <h5 class="card-title">Mas detalles y/o informacion</h5>
                    <p class="card-text">descripcion de la chamba ...</p>
                </div>
            </div>
        </div>

        <!-- ACORDEON INFO-->
        <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-verde-bosque" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseONE" aria-expanded="false" aria-controls="flush-collapseONE">
                        Ver mas
                    </button>
                </h2>
     <!-- ACORDEON-->
                <div id="flush-collapseONE" class="accordion-collapse collapse" >
                    <div class="accordion-body">
                        
                        <!-- CONTACTO-->

                        <div class="card">
                            <h5 class="card-header">CONTACTATE YA Y COMEINZA A CHAMBEAR </h5>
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


      </section>

<footer class="bg-verde-bosque py-4 mt-5">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <p class="text-blanco mb-0">© 2023 Dame Chamba. Todos los derechos reservados.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <a href="#" class="text-blanco me-3">Términos y condiciones</a>
            <a href="#" class="text-blanco">Política de privacidad</a>
          </div>
        </div>
      </div>
    </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>
@endsection