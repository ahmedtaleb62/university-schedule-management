<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Specialite;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {

    $matieres = Matiere::with(['enseignant', 'specialite'])->get();
    $enseignants = Enseignant::with('matieres')->get();

    return view('Frontend.index', compact('matieres', 'enseignants'));
}
    




    }

