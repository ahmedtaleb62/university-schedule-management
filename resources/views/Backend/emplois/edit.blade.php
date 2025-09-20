
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier l'emploi du temps</h4>
                <a href="{{ route('emplois-du-temps.show', $emploi->id) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
            </div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('emplois-du-temps.update', $emploi->id) }}" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="specialite_id" class="form-label">Spécialité <span class="text-danger">*</span></label>
                        <select name="specialite_id" id="specialite_id"
                                class="form-select @error('specialite_id') is-invalid @enderror" required>
                            <option value="" disabled>-- Sélectionnez une spécialité --</option>
                            @foreach($specialites as $specialite)
                                <option value="{{ $specialite->id }}"
                                    @selected(old('specialite_id', $emploi->specialite_id) == $specialite->id)>
                                    {{ $specialite->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('specialite_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="semestre" class="form-label">Semestre <span class="text-danger">*</span></label>
                        <select name="semestre" id="semestre"
                                class="form-select @error('semestre') is-invalid @enderror" required>
                            <option value="" disabled>-- Sélectionnez un semestre --</option>
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}"
                                    @selected(old('semestre', $emploi->semestre) == $i)>
                                    Semestre {{ $i }}
                                </option>
                            @endfor
                        </select>
                        @error('semestre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="annee_univ" class="form-label">Année universitaire <span class="text-danger">*</span></label>
                        <input type="text" name="annee_univ" id="annee_univ"
                               class="form-control @error('annee_univ') is-invalid @enderror"
                               value="{{ old('annee_univ', $emploi->annee_univ) }}"
                               placeholder="Ex: 2023-2024"
                               pattern="\d{4}-\d{4}" required>
                        <small class="form-text text-muted">Format: AAAA-AAAA</small>
                        @error('annee_univ')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="type"
                                class="form-select @error('type') is-invalid @enderror" required>
                            <option value="" disabled>-- Sélectionnez un type --</option>
                            <option value="cours" @selected(old('type', $emploi->type) == 'cours')>Cours</option>
                            <option value="test" @selected(old('type', $emploi->type) == 'test')>Test</option>
                            <option value="examen" @selected(old('type', $emploi->type) == 'examen')>Examen</option>
                            <option value="rattrapage" @selected(old('type', $emploi->type) == 'rattrapage')>Rattrapage</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo me-2"></i> Réinitialiser
                    </button>
                    <div>
                        <a href="{{ route('emplois-du-temps.show', $emploi->id) }}" class="btn btn-outline-danger me-3">
                            <i class="fas fa-times me-2"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Validation côté client
(function () {
    'use strict'

    const forms = document.querySelectorAll('.needs-validation')

    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })
})();

// Formater automatiquement l'année universitaire
document.getElementById('annee_univ').addEventListener('input', function(e) {
    const value = e.target.value.replace(/\D/g, '');
    if (value.length > 4) {
        e.target.value = `${value.substring(0, 4)}-${value.substring(4, 8)}`;
    } else {
        e.target.value = value;
    }
});
</script>
@endsection
