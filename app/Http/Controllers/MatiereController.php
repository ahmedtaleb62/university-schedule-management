<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Seance;
use App\Models\Specialite;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matieres = Matiere::with('enseignant')->get();
        return view('Backend.Matiere.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */

     public function create()
     {
         $enseignants = Enseignant::all();
         $specialites = Specialite::all();
         return view('Backend.Matiere.create', compact('enseignants', 'specialites'));
     }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validation des données avec messages en français
    $request->validate([
        'nom' => 'required|string|max:255|unique:matieres,nom,NULL,id,specialite_id,' . $request->specialite_id,
        'enseignant_id' => 'required|exists:enseignants,id',
        'specialite_id' => 'required|exists:specialites,id',

       // Validation de l'heure de fin
    ]);

    // Vérification qu'il n'y a pas de matière avec le même jour et la même heure



    // Création de la matière
    Matiere::create($request->all());

    // Redirection avec message de succès
    return redirect()->route('matieres.index')->with('success', 'Matière ajoutée avec succès.');
}




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matiere = Matiere::with(['enseignant', 'specialite'])->findOrFail($id);
        $enseignants = Enseignant::all();
        $specialites = Specialite::all();

        return view('Backend.Matiere.edit', compact('matiere', 'enseignants', 'specialites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'specialite_id' => 'required|exists:specialites,id'
        ], [
            'nom.required' => 'Le nom de la matière est obligatoire',
            'enseignant_id.required' => 'Veuillez sélectionner un enseignant',
            'specialite_id.required' => 'Veuillez sélectionner une spécialité'
        ]);

        try {
            $matiere = Matiere::findOrFail($id);
            $matiere->update([
                'nom' => $request->nom,
                'enseignant_id' => $request->enseignant_id,
                'specialite_id' => $request->specialite_id
            ]);

            return redirect()->route('matieres.index')
                            ->with('success', 'Matière mise à jour avec succès');

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $matiere = Matiere::findOrFail($id);

            // Vérifier s'il y a des séances associées
            if ($matiere->seances()->exists()) {
                return redirect()->back()
                                ->with('warning', 'Impossible de supprimer: cette matière a des séances associées');
            }

            $matiere->delete();

            return redirect()->route('matieres.index')
                            ->with('success', 'Matière supprimée avec succès');

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
