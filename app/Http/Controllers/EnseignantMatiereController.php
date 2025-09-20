<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EnseignantMatiereController extends Controller
{
    /**
     * Affiche toutes les matières d'un enseignant (pour dashboard)
     */
    public function index()
    {
        // 1. Récupération de tous les enseignants avec leurs matières et spécialités
        $enseignant = Auth::guard('enseignant')->user();

    // تحميل المواد مع التخصصات
    $matieres = $enseignant->matieres()
                  ->with('specialite')
                  ->orderBy('nom')
                  ->get();

    return view('Backend.Enseignants.index', compact('matieres'));
    }

    /**
     * Affiche le formulaire d'ajout de matière à un enseignant
     */
    public function create($enseignantId)
    {

    }

    /**
     * Associe une matière à un enseignant
     */
    public function store(Request $request, $enseignantId)
    {

    }

    /**
     * Affiche les détails d'une matière spécifique pour l'enseignant
     */
    public function show($enseignantId, $matiereId)
    {
        $matiere = Matiere::with(['enseignant', 'etudiants', 'cours'])
                     ->where('enseignant_id', $enseignantId)
                     ->findOrFail($matiereId);

        return view('enseignants.matieres.show', compact('matiere'));
    }

    /**
     * Supprime l'association d'une matière avec l'enseignant
     */
    public function destroy($enseignantId, $matiereId)
    {
        $matiere = Matiere::where('enseignant_id', $enseignantId)
                     ->findOrFail($matiereId);

        $matiere->enseignant_id = null;
        $matiere->save();

        return redirect()->route('enseignants.matieres.index', $enseignantId)
                     ->with('success', 'Matière retirée avec succès');
    }
}
