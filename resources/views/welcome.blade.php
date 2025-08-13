<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestión - DCCO</title>

  <!-- Fonts & Tailwind -->
  <link rel="preconnect" href="https://fonts.bunny.net" />
  <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" />
  @livewireScripts

  <style>
    body {
      font-family: "Nunito Sans", sans-serif;
      background-color: #f2f2f2; /* Gris claro */
      margin: 0;
      padding: 0;
    }

    #titulo {
      font-size: 2.5rem;
      color: #004225; /* Verde oscuro ESPE */
      font-weight: 800;
      text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.9);
    }

    #dcco {
      position: absolute;
      top: 40%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      z-index: 10;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 1.5rem 3rem;
      border-radius: 1rem;
      box-shadow: 0 0 15px rgba(0, 66, 37, 0.3);
    }

    #enlace1,
    #enlace2 {
      background-color: #004225; /* Verde oscuro */
      color: white;
      font-size: 1rem;
      font-weight: 700;
      padding: 8px 20px;
      border-radius: 10px;
      transition: background-color 0.3s ease;
      text-decoration: none;
      box-shadow: 0 3px 8px rgba(29, 111, 66, 0.4);
      display: inline-block;
    }

    #enlace1:hover,
    #enlace2:hover {
      background-color: #1d6f42; /* Verde medio */
      box-shadow: 0 5px 12px rgba(29, 111, 66, 0.7);
    }

    .contenedorSlider {
      position: fixed;
      bottom: 0;
      width: 100%;
      padding: 1rem 0;
      background-color: #ffffff;
      box-shadow: 0 -2px 10px rgba(0, 66, 37, 0.2);
      z-index: 50;
    }

    .swiper {
      width: 95%;
      margin: auto;
    }

    .swiper-wrapper {
      display: flex;
      align-items: stretch;
    }

    .swiper-slide {
      background: #004225; /* Verde oscuro */
      width: 280px;
      margin-right: 16px;
      border-radius: 12px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      overflow: hidden;
      box-shadow: 0 6px 12px rgba(0, 66, 37, 0.4);
      color: white;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: auto;
      min-height: 220px;
    }

    .swiper-slide:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0, 66, 37, 0.6);
    }

    .swiper-slide img {
      width: 100%;
      height: 80px;
      object-fit: cover;
      border-bottom: 3px solid #1d6f42; /* Verde medio */
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      box-shadow: inset 0 -1px 5px rgba(0, 0, 0, 0.15);
    }

    .swiper-description {
      padding: 1rem 1rem 1.2rem;
      width: 100%;
      text-align: center;
      transition: opacity 0.4s ease, transform 0.4s ease;
      font-weight: 600;
    }

    .swiper-description ul {
      opacity: 0;
      transform: translateY(10px);
      transition: opacity 0.4s ease, transform 0.4s ease;
      max-height: 100px;
      overflow-y: auto;
      padding-right: 6px;
      margin: 0;
      list-style-position: inside;
    }

    .swiper-slide:hover .swiper-description ul {
      opacity: 1;
      transform: translateY(0);
    }

    .swiper-description h1 {
      font-size: 1.25rem;
      font-weight: 800;
      margin-bottom: 0.7rem;
      color: #e0e0e0;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    }

    .swiper-description li {
      font-size: 0.9rem;
      color: #d6d6d6;
      text-align: left;
      margin-left: 1rem;
      padding-left: 0.3rem;
      border-left: 3px solid #1d6f42;
      margin-bottom: 0.3rem;
    }
  </style>
</head>

<body class="antialiased">
  <nav class="relative h-screen"
    style="background: url('{{ asset('images/EspeS.jpg') }}') no-repeat center center fixed; background-size: cover;">
    {{-- Logo --}}
    <div class="absolute top-0 left-0">
      <img class="w-60 h-auto ml-7 mt-4" src="{{ asset('images/dcco1.png') }}" alt="Logo DCCO" />
    </div>

    {{-- Login/Register --}}
    @if (Route::has('login'))
    <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
      @auth
      <a href="{{ url('/dashboard') }}" id="enlace1">Dashboard</a>
      @else
      <div class="absolute top-8 right-32">
        <a id="enlace1" href="{{ url('dashboard/login') }}">Ingresar</a>
      </div>
      @if (Route::has('register'))
      <div class="absolute top-8 right-4">
        <a id="enlace2" href="{{ url('dashboard/register') }}">Registrar</a>
      </div>
      @endif
      @endauth
    </div>
    @endif

    {{-- Título Central --}}
    <div id="dcco">
      <h1 id="titulo">DCCO</h1>
      <h1 id="titulo">Gestión del Departamento de Ciencias de la Computación</h1>
    </div>

    {{-- Slider Inferior --}}
    <section class="contenedorSlider">
      <div class="swiper">
        <div class="swiper-wrapper">
          {{-- Áreas --}}
          <div class="swiper-slide">
            <img src="{{ asset('images/area.png') }}" alt="Áreas" />
            <div class="swiper-description">
              <h1>Áreas</h1>
              <ul>
                @foreach($area as $area)
                <li>{{ $area->nombre_are }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          {{-- Materias --}}
          <div class="swiper-slide">
            <img src="{{ asset('images/mate.png') }}" alt="Materias" />
            <div class="swiper-description">
              <h1>Materias</h1>
              <ul>
                @foreach($materia as $materia)
                <li>{{ $materia->nombre_mat }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          {{-- Profesores --}}
          <div class="swiper-slide">
            <img src="{{ asset('images/pro.png') }}" alt="Profesores" />
            <div class="swiper-description">
              <h1>Profesores</h1>
              <ul>
                @foreach($docente as $docente)
                <li>{{ $docente->nombre_doc }} {{ $docente->apellido_doc }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          {{-- Carreras --}}
          <div class="swiper-slide">
            <img src="{{ asset('images/carrera.png') }}" alt="Carreras" />
            <div class="swiper-description">
              <h1>Carreras</h1>
              <ul>
                @foreach($carrera as $carrera)
                <li>{{ $carrera->nombre_car }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  </nav>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".swiper", {
      loop: true,
      slidesPerView: 3,
      spaceBetween: 20,
      breakpoints: {
        640: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });
  </script>
</body>

</html>
