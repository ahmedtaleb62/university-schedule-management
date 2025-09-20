
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier la Matière</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('matieres.update', $matiere->id) }}">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom de la matière <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nom') is-invalid @enderror"
                               id="nom" name="nom" value="{{ old('nom', $matiere->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="enseignant_id" class="form-label">Enseignant <span class="text-danger">*</span></label>
                        <select name="enseignant_id" id="enseignant_id"
                                class="form-select @error('enseignant_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($enseignants as $enseignant)
                                <option value="{{ $enseignant->id }}"
                                    @selected(old('enseignant_id', $matiere->enseignant_id) == $enseignant->id)>
                                    {{ $enseignant->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('enseignant_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="specialite_id" class="form-label">Spécialité <span class="text-danger">*</span></label>
                        <select name="specialite_id" id="specialite_id"
                                class="form-select @error('specialite_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($specialites as $specialite)
                                <option value="{{ $specialite->id }}"
                                    @selected(old('specialite_id', $matiere->specialite_id) == $specialite->id)>
                                    {{ $specialite->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('specialite_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('matieres.index') }}" class="btn btn-secondary">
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
