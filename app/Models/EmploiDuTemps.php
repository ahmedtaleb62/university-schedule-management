<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    use HasFactory;
    protected $table = 'emplois_du_temps';
    protected $fillable = [
        'specialite_id',
        'type',
        'semestre',
        'annee_univ',
    ];
    public function specialite() {
        return $this->belongsTo(Specialite::class);
    }

    public function seances() {
        return $this->hasMany(Seance::class, 'emploi_id');
    }




}
