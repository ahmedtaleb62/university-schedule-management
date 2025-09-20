<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

class SpecialiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specialites = Specialite::all();
        return view('Backend.Specialite.index', compact('specialites'));
     }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Backend.Specialite.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255'
        ]);

        Specialite::create($request->all());

        return redirect()->route('specialites.index')->with('success', 'Spécialité ajoutée avec succès.');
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
        $specialite = Specialite::findOrFail($id);
        return view('Backend.Specialite.edit', compact('specialite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom'
        ]);


        $specialite = Specialite::findOrFail($id);
        $specialite->update([
            'nom' => $request->nom,
        ]);

        return redirect()->route('specialites.index')
                         ->with('success', 'Spécialité mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $specialite = Specialite::findOrFail($id);
            $specialite->delete();

            return redirect()->route('specialites.index')
                             ->with('success', 'Spécialité supprimée avec succès');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}
