<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Ubuntu:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
 
<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>
<!-- Spinner End -->


<!-- Navbar Start -->
<div class="container-fluid sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark p-0">
            <a href="index.html" class="navbar-brand">
                <h1 class="text-white">FortunaSoftware</h1>
            </a>
            <button type="button" class="navbar-toggler ms-auto me-0" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto">
                    <a href="{{ route('welcome') }}" class="nav-item nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}">Accueil</a>
                    <a href="{{ route('apropos') }}" class="nav-item nav-link {{ request()->routeIs('apropos') ? 'active' : '' }}">À propos</a>
                    <a href="{{ route('service') }}" class="nav-item nav-link {{ request()->routeIs('service') ? 'active' : '' }}">Services</a>
                    <a href="{{ route('projet') }}" class="nav-item nav-link {{ request()->routeIs('projet') ? 'active' : '' }}">Projets</a>
                    <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                    </div>
                </div>

            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->

@yield('content')



<!-- Footer Start -->
 <!-- ===== Footer Adapté ===== -->
<div class="container-fluid bg-dark text-white footer pt-5">
  <div class="container py-5">
    <div class="row g-5 justify-content-between">
      
      <!-- Logo -->
      <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
        <h1 class="text-primary mb-3">FST-rdc.org</h1>
      </div>

      <!-- Coordonnées -->
      <div class="col-md-6 col-lg-6 wow fadeIn" data-wow-delay="0.3s">
        <h5 class="text-white mb-3">La société Fortuna Software and Training est située</h5>
        <p class="mb-1">N°8, Av. Isiro IMM. OKIMO 1er Niveau, Appartement 1 à Kinshasa/Gombe.</p>
        <p class="mb-1"><strong>+243 817 932 820</strong></p>
        <p class="mb-3"><a href="mailto:info@fst-rdc.org" class="text-primary">info@fst-rdc.org</a></p>

        <!-- Réseaux sociaux -->
        <div class="d-flex pt-2">
          <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
          <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-facebook-f"></i></a>
          <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-instagram"></i></a>
          <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-youtube"></i></a>
          <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

    </div>
  </div>

  <!-- Bas du footer -->
  <div class="container text-center border-top pt-3 wow fadeIn" data-wow-delay="0.1s">
    <p class="mb-0 text-white-50">
      © <span id="year"></span> <a class="text-primary" href="#">fortunaSoftware</a>. Tous droits réservés.
    </p>
  </div>
</div>
<!-- Footer End -->

<!-- Flèche retour en haut -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top pt-2">
  <i class="fas fa-arrow-up"></i>
</a>

<!-- Script pour l’année -->
<script>
  document.getElementById('year').textContent = new Date().getFullYear();
</script>

<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top pt-2"><i class="bi bi-arrow-up"></i></a>

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

<!-- Template Javascript -->
<script src="{{ asset('js/main.js') }}"></script>
</body>

</html>