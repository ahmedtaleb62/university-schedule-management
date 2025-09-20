<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Seance;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $seances = Seance::with(['matiere', 'emploi.specialite'])->get();
        return view('Backend.Seance.index', compact('seances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        $emplois = EmploiDuTemps::with('specialite')->get();
        return view('Backend.Seance.create', compact('matieres', 'emplois'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'emploi_id' => 'required|exists:emplois_du_temps,id',
            'matiere_id' => 'required|exists:matieres,id',
            'jour' => 'required|string',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
            'salle' => 'required|string',
        ]);

        Seance::create($request->all());

        return redirect()->route('seances.index')->with('success', 'Séance ajoutée avec succès.');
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
        $seance = Seance::with(['matiere.enseignant', 'emploi.specialite'])->findOrFail($id);

        $emplois = EmploiDuTemps::with('specialite')->get();
        $matieres = Matiere::with('enseignant')->get();
        $jours = ['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI', 'DIMANCHE'];

        return view('Backend.Seance.edit', compact('seance', 'emplois', 'matieres', 'jours'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'emploi_id' => 'required|exists:emplois_du_temps,id',
            'matiere_id' => 'required|exists:matieres,id',
            'jour' => 'required|in:LUNDI,MARDI,MERCREDI,JEUDI,VENDREDI,SAMEDI,DIMANCHE',
            'heure_debut' => 'required|',
            'heure_fin' => 'required|',
            'salle' => 'required|string|max:50'
        ], [
            'heure_fin.after' => 'L\'heure de fin doit être après l\'heure de début',
            'jour.in' => 'Jour invalide'
        ]);

        try {
            $seance = Seance::findOrFail($id);

            // Vérification des conflits d'horaire
            $conflict = Seance::where('id', '!=', $id)
                ->where('emploi_id', $request->emploi_id)
                ->where('jour', $request->jour)
                ->where(function($query) use ($request) {
                    $query->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                          ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                          ->orWhere(function($q) use ($request) {
                              $q->where('heure_debut', '<=', $request->heure_debut)
                                ->where('heure_fin', '>=', $request->heure_fin);
                          });
                })->exists();

            if ($conflict) {
                return back()->withErrors(['conflict' => 'Conflit d\'horaire avec une autre séance'])->withInput();
            }

            $seance->update($request->all());

            return redirect()->route('seances.index')
                            ->with('success', 'Séance mise à jour avec succès');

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
            $seance = Seance::findOrFail($id);
            $seance->delete();

            return redirect()->route('seances.index')
                            ->with('success', 'Séance supprimée avec succès');

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
