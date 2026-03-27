@extends('layouts.app')

@section('content')
<!-- Hero Start adapté à "Contact" -->
<div class="container-fluid pt-5 bg-primary hero-header">
    <div class="container pt-5">
        <div class="row g-5 pt-5">
            <!-- Texte à gauche -->
            <div class="col-lg-6 align-self-center text-center text-lg-start mb-lg-5">
                <div class="hero-content text-white animated slideInRight">
                    <h1 class="display-4 text-white mb-4 animated slideInRight">Contactez-nous</h1>
                    <p>
                        Vous avez une question ou souhaitez nous joindre ? <br>
                        N’hésitez pas à nous contacter via le formulaire ou par téléphone.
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
<!-- ===== Formulaire de contact ===== -->
<section class="section light" style="padding: 40px 20px; background-color: #f9f9f9;">
  <div class="container" style="max-width: 600px; margin: auto;">
    <h2 style="text-align: center; font-size: 2.2rem; color: #0b5ed7; margin-bottom: 20px;">Envoyez-nous un message</h2>

    @if(session('success'))
      <div class="alert alert-success" style="color: green; text-align: center; margin-bottom: 20px;">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('contact.send') }}" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
      @csrf

      <div style="display: flex; flex-direction: column;">
        <label for="name" style="margin-bottom: 5px; font-weight: 500;">Nom complet</label>
        <input type="text" id="name" name="name" required placeholder="Votre nom complet" class="input"
          style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
      </div>

      <div style="display: flex; flex-direction: column;">
        <label for="email" style="margin-bottom: 5px; font-weight: 500;">Adresse email</label>
        <input type="email" id="email" name="email" required placeholder="exemple@email.com" class="input"
          style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
      </div>

      <div style="display: flex; flex-direction: column;">
        <label for="subject" style="margin-bottom: 5px; font-weight: 500;">Sujet</label>
        <input type="text" id="subject" name="subject" required placeholder="Sujet de votre message" class="input"
          style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
      </div>

      <div style="display: flex; flex-direction: column;">
        <label for="message" style="margin-bottom: 5px; font-weight: 500;">Message</label>
        <textarea id="message" name="message" rows="5" required placeholder="Tapez votre message ici..." class="input"
          style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;"></textarea>
      </div>

      <button type="submit"
        style="padding: 12px; background-color:#0b5ed7; color: #fff; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: background-color 0.3s;">
        Envoyer le message
      </button>
    </form>
  </div>
</section>

<!-- ===== Coordonnées ===== -->
<section class="section light">
    <div class="container" style="text-align: center;">
        <h2>Nos coordonnées</h2>
        <p>📍 N°8, Av. Isiro IMM. OKIMO 1er Niveau, Appartement 1 à Kinshasa/Gombe</p>
        <p>📞 +243 817 932 820</p>
        <p>📧 info@fst-rdc.org</p>
    </div>
</section>
@endsection
