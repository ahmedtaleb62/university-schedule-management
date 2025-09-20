<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Models\Specialite;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emplois = EmploiDuTemps::with(['specialite', 'seances.matiere'])->get();
        return view('Backend.emplois.index', compact('emplois'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $specialites = Specialite::all();
        $matieres = Matiere::all(); // ⬅️ Ajout de la variable $matieres
        return view('Backend.emplois.create', compact('specialites' , 'matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'specialite_id' => 'required|exists:specialites,id',
            'annee_univ' => 'required|string',
            'type' => 'required|in:cours,test,examen,rattrapage',
        ]);

        EmploiDuTemps::create($request->all());

        return redirect()->route('emplois-du-temps.index')->with('success', 'Emploi du temps créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $emploi = EmploiDuTemps::with(['specialite', 'seances.matiere.enseignant'])
                    ->findOrFail($id);

        // تجميع الجلسات حسب اليوم والساعة
        $seancesGrouped = $emploi->seances->groupBy(['jour', function ($seance) {
            return explode('-', $seance->heure_debut)[0]; // استخراج ساعة البداية فقط
        }]);

        return view('Backend.emplois.show', compact('emploi', 'seancesGrouped'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $emploi = EmploiDuTemps::findOrFail($id);
        $specialites = Specialite::all();

        return view('Backend.emplois.edit', compact('emploi', 'specialites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'specialite_id' => 'required|exists:specialites,id',
            'semestre' => 'required|integer|between:1,6',
            'annee_univ' => 'required|string|max:9|regex:/^\d{4}-\d{4}$/',
            'type' => 'required|in:cours,test,examen,rattrapage'
        ], [
            'annee_univ.regex' => 'Le format de l\'année universitaire doit être AAAA-AAAA'
        ]);

        try {
            $emploi = EmploiDuTemps::findOrFail($id);
            $emploi->update($request->all());

            return redirect()->route('emplois-du-temps.index')
                            ->with('success', 'Emploi du temps mis à jour avec succès');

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
            $emploi = EmploiDuTemps::findOrFail($id);

            // التحقق من عدم وجود جلسات مرتبطة
            if ($emploi->seances()->exists()) {
                return redirect()->back()
                                ->with('warning', 'Impossible de supprimer: cet emploi contient des séances');
            }

            $emploi->delete();

            return redirect()->route('emplois-du-temps.index')
                            ->with('success', 'Emploi du temps supprimé avec succès');

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
