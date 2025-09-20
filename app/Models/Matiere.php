<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function enseignant() {
        return $this->belongsTo(Enseignant::class);
    }
    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function seances() {
        return $this->hasMany(Seance::class);
    }

}
