<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;

class EmploisShowController extends Controller
{


    public function showem() {
        $emplois = EmploiDuTemps::with(['specialite', 'seances' => function($query) {
            $query->with(['matiere.enseignant'])
                  ->orderBy('jour')
                  ->orderBy('heure_debut');
        }])->get();

        return view('Backend.emplois.emploi_du_temps', compact('emplois'));
    }

    // public function showem()
    // {
    //     $emplois = EmploiDuTemps::with(['specialite', 'seances.matiere.enseignant'])->get();

    //     // للتحقق من البيانات
    //     if ($emplois->isNotEmpty()) {
    //         logger('First Emploi:', $emplois->first()->toArray());
    //         logger('First Seance:', $emplois->first()->seances->first()->toArray() ?? []);
    //     }

    //     return view('Backend.emplois.emploi_du_temps', compact('emplois'));
    // }

}
