@extends('Partes.header')
@section('contenido')
   

    <!-- Carrusel -->

    <br>
    <div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('img/pre1.png') }}" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('img/pre2.png') }}" class="d-block w-100" alt="...">
    </div>
      
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

    <br>
     <!-- QUIENES SOMOS -->
     <div class="container-expand-lg text-center bg-verde-bosque"> <br>
     <blockquote class="blockquote">
     <h1 class="fw-bold text-blanco">  QUE ES... CHAMBEA PE?</h1> <br>
    </div>

    <div class="d-flex justify-content-center">
  <div class="card mb-3 w-75 border-top-3 border-top-success"> 
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ asset('img/conexion.png') }}" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title text-dark">CHAMBEA PE </h5>
          <p class="card-text">"Chambea Pe" es una plataforma digital innovadora que conecta directamente a trabajadores de oficios técnicos con personas y empresas que necesitan sus servicios. Funcionamos como un puente tecnológico que elimina las barreras del desempleo informal.</p>
        </div>
      </div>
    </div>
  </div>
</div>  


    <div class="d-flex justify-content-center">
      <div class="card mb-3 w-75 border-top-3 border-top-success">
        <div class="row g-0">
          <!-- TEXTO A LA IZQUIERDA -->
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title text-dark">¿A QUIÉNES AYUDA?</h5>
              <p class="card-text">TRABAJADORES:
                Personas con habilidades en plomería, electricidad, albañilería, carpintería y otros oficios que buscan oportunidades laborales estables.</p>
              <p>EMPLEADORES:
                Empresas locales, PYMEs y personas naturales que necesitan servicios técnicos confiables de manera inmediata.</p>
              <p>COMUNIDAD:
                Vecinos y localidades que buscan fortalecer la economía local y reducir el desempleo en la región. </p>
           </div>
          </div>
          
          <!-- IMAGEN A LA DERECHA -->
          <div class="col-md-4">
            <img src="{{ asset('img/empleo.jpg') }}" class="img-fluid rounded-start" alt="...">
          </div>
        </div>
      </div>
    </div>
      
      <div class="d-flex justify-content-center">
  <div class="card mb-3 w-75 border-top-3 border-top-success"> <!-- w-75 = 75% del ancho -->
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ asset('img/desempleo.jpg') }}" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title text-dark">¿QUÉ QUEREMOS LOGRAR?</h5>
          <p class="card-text">Democratizar el empleo eliminando la necesidad de títulos formales y valorando la experiencia práctica.</p>
          <p>    Digitalizar la contratación de servicios técnicos para hacerla más rápida, segura y eficiente.
            </p>
          <p>    Reducir el desempleo en Cusco y posteriormente expandirnos a otras regiones del Perú.
            </p>
          <p>    Empoderar trabajadores mediante certificaciones y capacitaciones que mejoren sus oportunidades laborales.
            </p>


        </div>
      </div>
    </div>
  </div>
</div> 



    <!-- CHAMBAS -->
    <div class="container-expand-lg text-center bg-verde-bosque" id="categorias"> <br>
     <blockquote class="blockquote">
     <h1 class="fw-bold text-blanco">  QUE OFICIOS PUEDES ENCONTRAR EN... CHAMBEA PE? </h1> <br>
    </div>
    <!-- Cards -->
    <div class="container mt-5 ">
      <div class="row row-cols-1 row-cols-md-5 g-4">
        
        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/niñera.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/albañil.png') }}" class="card-img-top" alt="...">
          </div>
        </div>
       
       <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/carpinteria.png') }}" class="card-img-top" alt="...">
          </div>
        </div>
       
       <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/cerrajero.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/cocinerp.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/drywall.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/electricista.png') }}" class="card-img-top" alt="...">
          </div>
        </div>
       <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/electro.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/gasfitero.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/jardineria.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/limpieza.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/pintor.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/sastre.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/soldador.png') }}" class="card-img-top" alt="...">
          </div>
        </div>

        <div class="col">
          <div class="card h-100 borde-verde-superior card-perfil">
            <img src="{{ asset('img/volantero.png') }}" class="card-img-top" alt="...">
          </div>
      </div>
    </div>
    <br>

    <!-- QUE QUIERES HACER? -->
     <div class="container-expand-lg text-center bg-verde-bosque"> <br>
     <blockquote class="blockquote">
     <h1 class="fw-bold text-blanco">  AHORA QUE SABES QUE ES CHAMBEA PE... QUE QUIERES HACER</h1> <br>
    </div>

     <div class="d-flex justify-content-center">
      <div class="card mb-3 w-75 border-top-3 border-top-success">
        <div class="row g-0">
          <!-- TEXTO A LA IZQUIERDA -->
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title text-dark ">👷 QUIERO CHAMBEAR</h5>
              <p class="card-text">Crea tu perfil, muestra tus habilidades y comienza a recibir ofertas de trabajo inmediatas.</p>
              <p>¡Conéctate con empleadores en tu zona!</p>
              <button class="btn btn-warning text-dark">Contratar</button>
            </div>
          </div>
          
          <!-- IMAGEN A LA DERECHA -->
          <div class="col-md-4">
            <img src="{{ asset('img/QC.png') }}" class="img-fluid rounded-start" alt="...">
          </div>
        </div>
      </div>
    </div>
      
      <div class="d-flex justify-content-center">
  <div class="card mb-3 w-75 border-top-3 border-top-success"> 
    <div class="row g-0">
      <div class="col-md-4">
        <img src="{{ asset('img/CH.png') }}" class="img-fluid rounded-start" alt="...">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h5 class="card-title text-dark">💼 QUIERO UN CHAMBEADOR</h5>
          <p class="card-text">Encuentra trabajadores calificados para tus proyectos. Filtra por oficio, experiencia y ubicación.</p>
            <p>¡Soluciones rápidas y confiables!</p>
          <button class="btn btn-warning text-dark">Contratar</button>

        </div>
      </div>
    </div>
  </div>
</div> 

    <!-- Footer -->
    @include('Partes.footer')
    <script src="{{ asset('solicitudesAJAX/solicitud_logout.js') }}" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
@endsection