<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectDisplayController extends Controller
{
    public function index()
    {
        // Récupère tous les projets de la base de données
        $projects = Project::latest()->get();

        // Envoie les projets à la vue "projet"
        return view('projet', compact('projects'));
    }
}
