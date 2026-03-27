@extends('layouts.app')

@section('content')

<!-- ===== Hero Section ===== -->
<header class="hero">
  <nav class="navbar sticky-top">
  <div class="container">
    <div class="logo">FST-rdc.org</div>

    <button class="menu-toggle" id="menu-toggle">&#9776;</button>
    <script>
  document.getElementById('menu-toggle').addEventListener('click', function () {
    document.getElementById('nav-menu').classList.toggle('show');
  });
</script>
    <ul class="nav-links navbar-nav" id="nav-menu">
      <li><a href="{{ route('welcome') }}" class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}">Accueil</a></li>
      <li><a href="{{ route('apropos') }}" class="nav-link {{ request()->routeIs('apropos') ? 'active' : '' }}">À propos</a></li>
      <li><a href="{{ route('service') }}" class="nav-link {{ request()->routeIs('service') ? 'active' : '' }}">Services</a></li>
      <li><a href="{{ route('projet') }}" class="nav-link {{ request()->routeIs('projet') ? 'active' : '' }}">Projets</a></li>
      <li><a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
  </div>
</nav>

<div class="hero-content" style="max-width: 900px; margin: 0 auto; padding: 40px 20px; text-align: center;">
  <h1 style="font-size: 2.5rem; color: white; margin-bottom: 20px;">À propos de nous</h1>

  <p style="font-size: 1.1rem; line-height: 1.8; color: white; margin-bottom: 20px;">
    Depuis 2015, <strong>Fortuna Software and Training</strong> s’engage à promouvoir l’élite informatique en République Démocratique du Congo
    grâce à la formation, au développement d'applications et à l’appui technique.
  </p>

  <div id="more-content" style="display: none;">
    <p style="font-size: 1.1rem; line-height: 1.8; color:white;">
      Nous croyons fermement que l’éducation technologique, l’accompagnement des talents locaux et l’innovation
      sont des leviers puissants pour le développement durable du numérique.
      Notre objectif est de créer des solutions adaptées aux besoins concrets de la population et des entreprises,
      tout en contribuant à un avenir plus connecté et inclusif.
    </p>
  </div>

    <div class="hero-buttons">
    <button id="read-more-btn" class="btn btn-filled">Lire la suite</button>
<button class="btn btn-outline" onclick="window.location.href='{{ route('contact') }}'">Nous contacter</button>
</div>
    </div>
</div>
<script>
    // Bouton "Lire la suite"
    const btn = document.getElementById('read-more-btn');
    const moreContent = document.getElementById('more-content');

    btn.addEventListener('click', function () {
        if (moreContent.style.display === 'none') {
            moreContent.style.display = 'block';
            btn.textContent = 'Réduire';
        } else {
            moreContent.style.display = 'none';
            btn.textContent = 'Lire la suite';
        }
    });

    // Bouton "Nous contacter"
    const contactBtn = document.getElementById('contact-btn');
    contactBtn.addEventListener('click', function () {
      
    });
</script>


    <script>
        const btn = document.getElementById('read-more-btn');
        const moreContent = document.getElementById('more-content');

        btn.addEventListener('click', function () {
            if (moreContent.style.display === 'none') {
                moreContent.style.display = 'block';
                btn.textContent = 'Réduire';
            } else {
                moreContent.style.display = 'none';
                btn.textContent = 'Lire la suite';
            }
        });
    </script>
</header>

<!-- ===== Section Présentation ===== -->

<section class="section light" style="padding: 80px 20px; background-color: #f9f9f9;">
  <div class="container" style="max-width: 1000px; margin: 0 auto; text-align: center;">

    <!-- Qui sommes-nous -->
    <h2 style="font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Qui sommes-nous ?</h2>
    <p style="font-size: 1.1rem; color: #333; line-height: 1.8; max-width: 800px; margin: 0 auto;">
      Fortuna Software and Training est une entreprise congolaise fondée en 2015. Elle œuvre pour l’émergence des talents numériques à travers des solutions logicielles innovantes et des formations adaptées aux besoins actuels du marché.
    </p>

    <!-- Espacement -->
    <div style="height: 60px;"></div>

    <!-- Notre mission -->
    <h2 style="font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Notre mission</h2>
    <p style="font-size: 1.1rem; color: #333; line-height: 1.8; max-width: 800px; margin: 0 auto;">
      Offrir des services informatiques de qualité pour favoriser l’autonomisation numérique des entreprises, des institutions et des jeunes talents.
    </p>

    <!-- Espacement -->
    <div style="height: 60px;"></div>

    <!-- Notre vision -->
    <h2 style="font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Notre vision</h2>
    <p style="font-size: 1.1rem; color: #333; line-height: 1.8; max-width: 800px; margin: 0 auto;">
      Être un acteur majeur du numérique en Afrique centrale, reconnu pour la qualité de ses formations, de ses produits et de son accompagnement technique.
    </p>

  </div>
</section>

<!-- ===== Nos valeurs ===== -->
<section class="section light">
    <div class="container services">
        <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Nos valeurs fondamentales</h2>
        <div class="cards">
            <div class="cardser">
                <i class="fas fa-user-shield"></i>
                <h3>Intégrité</h3>
                <p>Nous respectons nos engagements et valorisons l’honnêteté dans toutes nos actions.</p>
            </div>
            <div class="cardser">
                <i class="fas fa-brain"></i>
                <h3>Innovation</h3>
                <p>Nous cherchons constamment des solutions créatives et durables.</p>
            </div>
            <div class="cardser">
                <i class="fas fa-hands-helping"></i>
                <h3>Engagement</h3>
                <p>Nous nous engageons à accompagner nos partenaires vers le succès.</p>
            </div>
            <div class="cardser">
                <i class="fas fa-users"></i>
                <h3>Collaboration</h3>
                <p>Le travail d’équipe est au cœur de notre productivité et de notre impact.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== Partenaires ===== -->
<section class="section light">
    <div class="container">
        <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Nos partenaires</h2>
        <p style="text-align: center;">
            Fortuna Software and Training travaille en collaboration avec des universités, ONG, institutions publiques et entreprises locales pour promouvoir la transformation digitale.
        </p>
        <div class="partners-logos" style="display: flex; justify-content: center; gap: 40px; margin-top: 30px; flex-wrap: wrap;">
            <img src="/images/partner1.png" alt="Partenaire 1" style="height: 50px;">
            <img src="/images/partner2.png" alt="Partenaire 2" style="height: 50px;">
            <img src="/images/partner3.png" alt="Partenaire 3" style="height: 50px;">
        </div>
    </div>
</section>

<!-- ===== Footer ===== -->
<!-- ===== Footer ===== -->
<footer class="footer" style="background-color: #001f3f; padding: 40px 20px 60px; color: white; position: relative;">

  <!-- Contenu principal -->
  <div class="footer-content" style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px;">
    
    <!-- Partie gauche (titre) -->
    <div class="footer-left">
      <h1 style="font-size: 1.8rem; color:  #0b5ed7; margin-bottom: 10px;">FST-rdc.org</h1>
    </div>

    <!-- Partie droite (infos et icônes) -->
    <div class="footer-right" style="max-width: 600px;">
      <h2 style="font-size: 1.2rem; margin-bottom: 10px;">La société Fortuna Software and Training est située</h2>
      <p style="margin: 5px 0;">N°8, Av. Isiro IMM. OKIMO 1er Niveau, Appartement 1 à Kinshasa/Gombe.</p>
      <p style="margin: 5px 0;"><strong>+243 817 932 820</strong></p>
      <p style="margin: 5px 0;"><a href="mailto:info@fst-rdc.org" style="color:  #0b5ed7;">info@fst-rdc.org</a></p>

      <!-- Icônes sociales -->
<div class="social-iconss" style="margin-top: 15px; display: flex; gap: 12px; align-items: center;">
  <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
  <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
  <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
  <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
  <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
</div>

<style>
  .social-link {
    color: gray;
    font-size: 16px;
    transition: color 0.3s ease;
  }

  .social-link:hover {
    background: white;
  }
</style>

    </div>
  </div>

  <!-- Bas du footer -->
  <div class="footer-bottom" style="text-align: center; margin-top: 30px; font-size: 0.9rem;">
    <p>
      © <span id="year"></span> <a href="#" style="color:  #0b5ed7;">fortunaSoftware</a>. Tous droits réservés.
    </p>
  </div>

  <!-- Flèche retour en haut -->
  <button onclick="scrollToTop()" title="Retour en haut"
    style="position: absolute; bottom: 15px; right: 15px; background:  #0b5ed7; border: none; border-radius: 50%; padding: 10px; cursor: pointer; box-shadow: 0 0 10px rgba(0,0,0,0.3);">
    <i class="fas fa-arrow-up" style="color: white; font-size: 16px;"></i>
  </button>
</footer>

<!-- Script pour retour en haut -->
<script>
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
  document.getElementById('year').textContent = new Date().getFullYear();
</script>

@endsection
