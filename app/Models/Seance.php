<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function matiere() {
        return $this->belongsTo(Matiere::class);
    }

    public function emploi() {
        return $this->belongsTo(EmploiDuTemps::class, 'emploi_id');
    }

}
