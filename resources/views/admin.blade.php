@extends('layouts.app')

@section('content')

<!-- ===== Section Héro : Titre page admin ===== -->
<header class="hero">
  <div class="hero-content">
    <h1>Ajouter un Projet</h1>
    <p>Complétez le formulaire ci-dessous pour enregistrer un nouveau projet.</p>
  </div>
</header>

<!-- ===== Section Formulaire Ajout Projet ===== -->
<section class="section light" style="padding: 60px 20px;">
  <div class="container" style="max-width: 700px; margin: auto;">
    <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

      @if ($errors->any())
        <div style="background: #f8d7da; color: #842029; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
          <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (session('success'))
        <div style="background: #d1e7dd; color: #0f5132; border-radius: 5px; padding: 15px; margin-bottom: 20px;">
          {{ session('success') }}
        </div>
      @endif

      <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 20px;">
          <label for="title" style="display: block; font-weight: bold; margin-bottom: 5px;">Titre du projet</label>
          <input type="text" name="title" id="title" class="form-control" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;" required>
        </div>

        <div style="margin-bottom: 20px;">
          <label for="description" style="display: block; font-weight: bold; margin-bottom: 5px;">Description</label>
          <textarea name="description" id="description" class="form-control" rows="4" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"></textarea>
        </div>

        <div style="margin-bottom: 20px;">
          <label for="image" style="display: block; font-weight: bold; margin-bottom: 5px;">Image du projet</label>
          <input type="file" name="image" id="image" class="form-control" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="text-align: center;">
          <button type="submit" class="btn btn-filled" style="background-color: #0b5ed7; color: white; padding: 12px 25px; border-radius: 5px; border: none; cursor: pointer;">
            Ajouter le projet
          </button>
        </div>

      </form>
    </div>
  </div>
</section>

@endsection
