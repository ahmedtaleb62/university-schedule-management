<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;

class EmploisFrontendController extends Controller
{
    public function emplois()
{
    $emplois = EmploiDuTemps::with(['specialite', 'seances' => function($query) {
        $query->with(['matiere.enseignant'])
              ->orderBy('jour')
              ->orderBy('heure_debut');
    }])->get();

    return view('Frontend.emplois', compact('emplois'));
}
}
