
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Modifier la Spécialité</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('specialites.update', $specialite->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la Spécialité</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror"
                           id="nom" name="nom" value="{{ old('nom', $specialite->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('specialites.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Retour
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
