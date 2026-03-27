@extends('layouts.app')

@section('content')

    <!-- ===== En-tête spécifique à cette page ===== -->
    <!-- Hero Start adapté à "Nos services" -->
<div class="container-fluid pt-5 bg-primary hero-header">
    <div class="container pt-5">
        <div class="row g-5 pt-5">
            <!-- Texte à gauche -->
            <div class="col-lg-6 align-self-center text-center text-lg-start mb-lg-5">
                <div class="hero-content text-white animated slideInRight">
                    <h1 class="display-4 text-white mb-4 animated slideInRight">Nos services</h1>
                    <p>
                        Nous proposons une large gamme de services, <br>
                        pour accompagner la transformation digitale des entreprises et institutions.
                    </p>
                    <div class="hero-buttons mt-3">
                        <button id="contact-btn" class="btn btn-light text-primary">Nous contacter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


    <!-- ===== Services détaillés ===== -->
    <div class="container-fluid bg-light mt-5 py-5">
  <div class="container py-5">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="btn btn-sm border rounded-pill text-primary px-3 mb-3">Nos services</div>
        <h1 class="mb-4">Tout ce qui touche à l'informatique</h1>
        <p class="mb-4">
          Chez Fortuna Software and Training, nous offrons une gamme complète de services informatiques :
          développement d’applications, formations professionnelles, appui technique et analyse de données.
          Notre objectif est de renforcer la transformation digitale à travers des solutions personnalisées et efficaces.
        </p>
        <a href="/contact" class="btn btn-light text-primary" role="button">Nous contacter</a>


      </div>

      <div class="col-lg-7">
        <div class="row g-4">
          <div class="col-md-6">
            <div class="row g-4">
              <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                  <div class="service-icon btn-square">
                    <i class="fas fa-code fa-2x"></i>
                  </div>
                  <h5 class="mb-3">Développement d'applications</h5>
                  <p>Nous concevons des logiciels sur mesure adaptés aux besoins spécifiques de chaque client.</p>
                  <a class="btn px-3 mt-auto mx-auto" href="#">En savoir plus</a>
                </div>
              </div>

              <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                  <div class="service-icon btn-square">
                    <i class="fas fa-tools fa-2x"></i>
                  </div>
                  <h5 class="mb-3">Appui technique</h5>
                  <p>Nous assurons un accompagnement technique à distance ou sur site selon les besoins.</p>
                  <a class="btn px-3 mt-auto mx-auto" href="#">En savoir plus</a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 pt-md-4">
            <div class="row g-4">
              <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                  <div class="service-icon btn-square">
                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                  </div>
                  <h5 class="mb-3">Formation</h5>
                  <p>Des sessions adaptées aux débutants comme aux professionnels pour renforcer leurs compétences numériques.</p>
                  <a class="btn px-3 mt-auto mx-auto" href="#">En savoir plus</a>
                </div>
              </div>

              <div class="col-12 wow fadeIn" data-wow-delay="0.7s">
                <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                  <div class="service-icon btn-square">
                    <i class="fas fa-chart-line fa-2x"></i>
                  </div>
                  <h5 class="mb-3">Analyse de données</h5>
                  <p>Nous vous aidons à interpréter vos données pour une meilleure prise de décision stratégique.</p>
                  <a class="btn px-3 mt-auto mx-auto" href="#">En savoir plus</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- ===== Appels à l'action ===== -->
    <section class="section dark" style="text-align: center;">
        <div class="container">
            <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Prêt à booster votre productivité ?</h2>
            <p>Contactez-nous dès aujourd’hui pour discuter de votre projet ou pour en savoir plus sur nos formations.</p>
             <a href="/contact" class="btn btn-light text-primary" role="button">Discutons ensemble</a>
        </div>
    </section>

    <!-- Script redirection bouton "Nous contacter" -->
    <script>
        const contactBtn = document.getElementById('contact-btn');
        contactBtn.addEventListener('click', function () {
            window.location.href = "{{ route('contact') }}";
        });
    </script>
@endsection
