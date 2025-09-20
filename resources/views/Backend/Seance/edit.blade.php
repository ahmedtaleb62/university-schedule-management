
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier la Séance</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('seances.update', $seance->id) }}">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="emploi_id" class="form-label">Emploi du temps <span class="text-danger">*</span></label>
                        <select name="emploi_id" id="emploi_id" class="form-select @error('emploi_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($emplois as $emploi)
                                <option value="{{ $emploi->id }}" @selected(old('emploi_id', $seance->emploi_id) == $emploi->id)>
                                    {{ $emploi->specialite->nom }} - {{ $emploi->annee_univ }}
                                </option>
                            @endforeach
                        </select>
                        @error('emploi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="matiere_id" class="form-label">Matière <span class="text-danger">*</span></label>
                        <select name="matiere_id" id="matiere_id" class="form-select @error('matiere_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" @selected(old('matiere_id', $seance->matiere_id) == $matiere->id)>
                                    {{ $matiere->nom }} ({{ $matiere->enseignant->nom }})
                                </option>
                            @endforeach
                        </select>
                        @error('matiere_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="jour" class="form-label">Jour <span class="text-danger">*</span></label>
                        <select name="jour" id="jour" class="form-select @error('jour') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($jours as $jour)
                                @php
                                    $jourName = [
                                        'LUNDI' => 'Lundi',
                                        'MARDI' => 'Mardi',
                                        'MERCREDI' => 'Mercredi',
                                        'JEUDI' => 'Jeudi',
                                        'VENDREDI' => 'Vendredi',
                                        'SAMEDI' => 'Samedi',
                                        'DIMANCHE' => 'Dimanche'
                                    ][$jour];
                                @endphp
                                <option value="{{ $jour }}" @selected(old('jour', $seance->jour) == $jour)>
                                    {{ $jourName }}
                                </option>
                            @endforeach
                        </select>
                        @error('jour')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="heure_debut" class="form-label">Heure de début <span class="text-danger">*</span></label>
                        <input type="time" name="heure_debut" id="heure_debut"
                               class="form-control @error('heure_debut') is-invalid @enderror"
                               value="{{ old('heure_debut', $seance->heure_debut) }}" required>
                        @error('heure_debut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="heure_fin" class="form-label">Heure de fin <span class="text-danger">*</span></label>
                        <input type="time" name="heure_fin" id="heure_fin"
                               class="form-control @error('heure_fin') is-invalid @enderror"
                               value="{{ old('heure_fin', $seance->heure_fin) }}" required>
                        @error('heure_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="salle" class="form-label">Salle <span class="text-danger">*</span></label>
                        <input type="text" name="salle" id="salle"
                               class="form-control @error('salle') is-invalid @enderror"
                               value="{{ old('salle', $seance->salle) }}" required>
                        @error('salle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if($errors->has('conflict'))
                    <div class="alert alert-danger mb-4">
                        {{ $errors->first('conflict') }}
                    </div>
                @endif

                <div class="d-flex justify-content-between">
                    <a href="{{ route('seances.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
