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


  <div class="hero-content">
    <span class="badge">FortunaSoftware</span>

    <h1>Notre vision</h1>
    <p>
      Participer activement à la transformation digitale par le développement des applications,<br> le support et la formation afin de rendre le secteur du numérique plus attrayant et générateur de revenu.
    </p>

    {{-- Texte additionnel qui s'affiche au-dessus des boutons --}}
    <div id="more-content" class="hero-more" style="display: none;">
      <p>
        Nous croyons que l’innovation, <br>la formation continue et l’accompagnement des talents locaux sont les piliers d’un écosystème numérique durable.<br> C’est pourquoi nous développons des solutions adaptées aux besoins réels de notre communauté.
      </p>
    </div>

    <div class="hero-buttons">
      <button id="read-more-btn" class="btn btn-filled">Lire la suite</button>
      <button class="btn btn-outline" onclick="window.location.href='{{ route('contact') }}'">Nous contacter</button>
    </div>
  </div>
</header>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById('read-more-btn');
    const moreContent = document.getElementById('more-content');

    btn.addEventListener('click', function () {
      const isHidden = moreContent.style.display === 'none' || moreContent.style.display === '';
      moreContent.style.display = isHidden ? 'block' : 'none';
      btn.textContent = isHidden ? 'Réduire' : 'Lire la suite';
    });
  });
</script>


<!-- ===== Depuis 2015 Section ===== -->
<section class="section white">
  <div style="max-width: 800px; margin: 0 auto; text-align: center; padding: 40px 20px;">
    
    <a href="{{ route('apropos') }}" class="badgeabout">
  À propos de FortunaSoftware
</a>

    <h2 style="margin-top: 30px; font-size: 2rem; color: black;">
      Fortuna Software and Training  
    </h2>

    <p style="margin-top: 20px; font-size: 1rem; line-height: 1.8; color: #333;">
      Depuis 2015 La société <strong>Fortuna Software and Training</strong> est une SARLU créée en 2015 dans le souci de promouvoir l’élite informatique 
      par la formation sur les outils informatiques divers et le coaching dans le développement des applications informatiques.
      <br><br>
      Ses numéros d’identification nationale et RCCM sont respectivement <strong>01-83-N01791J</strong> et 
      <strong>CD/KIN/RCCM/15-B-8171</strong>.
    </p>

    <div class="social-icons" style="margin-top: 30px;">
      <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
      <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
      <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
      <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    </div>
    
  </div>
</section>

<!-- ===== Domaines Section ===== -->
<section class="section light">
  <div class="container services">
    <h2 style="text-align: center;">Tout ce qui touche à l'informatique</h2>
    <div class="cards">
      <div class="cardser">
        <i class="fas fa-code"></i>
        <h3>Développement d'application</h3>
        <p>Nous réalisons des logiciels sur mesure.</p>
      </div>
      <div class="cardser">
        <i class="fas fa-chalkboard-teacher"></i>
        <h3>Formation</h3>
        <p>Sessions adaptées pour les débutants et pros.</p>
      </div>
      <div class="cardser">
        <i class="fas fa-tools"></i>
        <h3>Appui technique</h3>
        <p>Assistance à distance ou sur site.</p>
      </div>
      <div class="cardser">
        <i class="fas fa-chart-line"></i>
        <h3>Analyse de données</h3>
        <p>Interprétation avancée des données métiers.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== Projets récents Section ===== -->
<section class="section blue">
  <div class="container services">
    <h2>Explorer nos récentes réalisations</h2>
    <div class="cards">
      <div class="card">
        <img class="card-img" src="/images/gris.jpg" alt="Plateforme de gestion scolaire">
        <div class="card-overlay">
          <h3>Plateforme de gestion scolaire</h3>
          <p>Un outil complet pour la gestion académique.</p>
        </div>
      </div>
      <div class="card">
        <img class="card-img" src="/images/gris.jpg" alt="Système de suivi logistique">
        <div class="card-overlay">
          <h3>Système de suivi logistique</h3>
          <p>Optimisation de la chaîne d’approvisionnement.</p>
        </div>
      </div>
      <div class="card">
        <img class="card-img" src="/images/gris.jpg" alt="Application mobile santé">
        <div class="card-overlay">
          <h3>Application mobile santé</h3>
          <p>Suivi médical et sensibilisation à distance.</p>
        </div>
      </div>
    </div>
  </div>
</section>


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
