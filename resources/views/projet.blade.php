@extends('layouts.app')

@section('content')

<!-- Hero Start adapté à "Nos projets" -->
<div class="container-fluid pt-5 bg-primary hero-header">
    <div class="container pt-5">
        <div class="row g-5 pt-5">
            <!-- Texte à gauche -->
            <div class="col-lg-6 align-self-center text-center text-lg-start mb-lg-5">
                <div class="hero-content text-white animated slideInRight">
                    <h1 class="display-4 text-white mb-4 animated slideInRight">Nos projets</h1>
                    <p>
                        Découvrez nos réalisations et projets concrets, <br>
                        développés pour répondre aux besoins de nos clients et partenaires.
                    </p>
                    <div class="hero-buttons mt-3">
                        <a href="/contact" class="btn btn-light text-primary" role="button">Nous contacter</a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->


<!-- ===== Section Projets Récents ===== -->
<section class="section light" style="padding: 60px 20px; background-color: #f9f9f9;">
  <div class="container">
    <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 40px;">
      Explorer nos récentes réalisations
    </h2>

    <div class="cards" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 25px;">
      @forelse ($projects as $project)
        <div class="card" style="
          width: 250px;
          height: 390px;
          background: #fff;
          border-radius: 12px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.08);
          overflow: hidden;
          display: flex;
          flex-direction: column;
          transition: transform 0.3s ease;
        ">
          {{-- Image --}}
          @if ($project->image)
            <div style="width: 100%; height: 160px; overflow: hidden;">
              <img src="{{ asset($project->image) }}" alt="{{ $project->title ?? $project->titre }}"
                   style="width: 100%; height: 100%; object-fit: cover;">
            </div>
          @endif

          {{-- Contenu --}}
          <div style="padding: 12px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
              <h3 style="color: #0b5ed7; font-size: 1.1rem; margin-bottom: 8px;">
                {{ $project->title ?? $project->titre }}
              </h3>

              @if (!empty($project->description))
                <p style="font-size: 0.85rem; color: #444; line-height: 1.3; margin-bottom: 8px;">
                  {{ \Illuminate\Support\Str::limit($project->description, 80) }}
                </p>
              @endif

              @if (!empty($project->client))
                <p style="font-size: 0.8rem; margin-bottom: 8px;">
                  <strong>Client :</strong> {{ $project->client }}
                </p>
              @endif

              {{-- Bouton rollback aligné à gauche --}}
              <a href="{{ url()->previous() }}" title="Retour"
                 style="display: inline-block; background-color: rgba(255,255,255,0.95);
                 border-radius: 50%; padding: 6px 8px; color: #0b5ed7; font-size: 14px;
                 text-decoration: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                 transition: background 0.2s; margin-bottom: 8px;">
                <i class="fas fa-arrow-right"></i>
              </a>

              @if (!empty($project->lien))
                <a href="{{ $project->lien }}" target="_blank"
                   style="display: inline-block; font-size: 0.85rem; color: #0b5ed7; font-weight: bold; text-decoration: none;">
                  🔗 Voir le projet
                </a>
              @endif
            </div>
          </div>
        </div>
      @empty
        <p style="text-align:center; width: 100%;">Aucun projet disponible pour le moment.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ===== Section Appel à l'action ===== -->
<section class="section white" style="text-align: center; padding: 60px 20px;">
  <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Vous avez une idée de projet ?</h2>
  <p style="margin-top: 20px;">Nous sommes prêts à la transformer en une solution concrète et performante. Contactez-nous pour en discuter !</p>
 <a href="/contact" class="btn btn-light text-primary" role="button">Nous contacter</a>


</section>


@endsection
