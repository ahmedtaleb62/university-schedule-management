@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-book me-2"></i>Ajouter une nouvelle matière</h4>
                <a href="{{ route('matieres.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
            </div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('matieres.store') }}" class="needs-validation" novalidate>
                @csrf

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="nom" class="form-label">Nom de la matière <span class="text-danger">*</span></label>
                        <input type="text" name="nom" id="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}"
                               required>
                        @error('nom')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="enseignant_id" class="form-label">Enseignant <span class="text-danger">*</span></label>
                        <select name="enseignant_id" id="enseignant_id"
                                class="form-select @error('enseignant_id') is-invalid @enderror"
                                required>
                            <option value="" disabled selected>-- Sélectionner un enseignant --</option>
                            @foreach($enseignants as $enseignant)
                                <option value="{{ $enseignant->id }}" @selected(old('enseignant_id') == $enseignant->id)>
                                    {{ $enseignant->nom }} {{ $enseignant->prenom ?? '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('enseignant_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="specialite_id" class="form-label">Spécialité <span class="text-danger">*</span></label>
                        <select name="specialite_id" id="specialite_id"
                                class="form-select @error('specialite_id') is-invalid @enderror"
                                required>
                            <option value="" disabled selected>-- Sélectionner une spécialité --</option>
                            @foreach($specialites as $specialite)
                                <option value="{{ $specialite->id }}" @selected(old('specialite_id') == $specialite->id)>
                                    {{ $specialite->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('specialite_id')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <!-- يمكن إضافة المزيد من الحقول هنا إذا لزم الأمر -->
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-secondary me-3">
                        <i class="fas fa-undo me-1"></i> Réinitialiser
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Enregistrer
                    </button>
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
</script>
@endsection


