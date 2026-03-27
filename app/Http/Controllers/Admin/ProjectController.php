<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Affiche la liste des projets (à faire plus tard si besoin).
     */
    public function index()
    {
        //
    }

    /**
     * Affiche le formulaire de création d'un projet.
     */
    public function create()
    {
        return view('admin');
    }

    /**
     * Enregistre un nouveau projet dans la base de données.
     */
    public function store(Request $request)
    {
        // Valider les données du formulaire
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Créer un nouveau projet
        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;

        // Gérer l'image
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/projects'), $imageName);
            $project->image = 'uploads/projects/' . $imageName;
        }

        // Sauvegarder dans la base
        $project->save();

        // Rediriger avec un message de succès
        return redirect()->back()->with('success', 'Projet ajouté avec succès.');
    }

    /**
     * Affiche un projet spécifique (optionnel).
     */
    public function show($id)
    {
        //
    }

    /**
     * Affiche le formulaire d’édition d’un projet (optionnel).
     */
    public function edit($id)
    {
        //
    }

    /**
     * Met à jour un projet existant (optionnel).
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Supprime un projet (optionnel).
     */
    public function destroy($id)
    {
        //
    }
}
