
{{-- @extends('Backend.includes.dashboard')
@section('content')
<h2>Ajouter une séance</h2>
<form method="POST" action="{{ route('seances.store') }}">
    @csrf
    Emploi:
    <select name="emploi_id">
        @foreach($emplois as $emploi)
            <option value="{{ $emploi->id }}">{{ $emploi->specialite->nom }} - {{ $emploi->type }}</option>
        @endforeach
    </select><br>

    Matière:
    <select name="matiere_id">
        @foreach($matieres as $matiere)
            <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
        @endforeach
    </select><br>

    Jour:
    <select name="jour">
        <option>LUNDI</option><option>MARDI</option><option>MERCREDI</option>
        <option>JEUDI</option><option>VENDREDI</option><option>SAMEDI</option><option>DIMANCHE</option>
    </select><br>

    Heure début: <input type="time" name="heure_debut"><br>
    Heure fin: <input type="time" name="heure_fin"><br>
    Salle: <input type="text" name="salle"><br>

    <button type="submit">Ajouter</button>
</form>
@endsection --}}
@extends('Backend.includes.dashboard')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h2 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Ajouter une nouvelle séance</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('seances.store') }}" class="needs-validation" novalidate>
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="emploi_id" class="form-label">Emploi du temps <span class="text-danger">*</span></label>
                    <select name="emploi_id" id="emploi_id" class="form-select @error('emploi_id') is-invalid @enderror" required>
                        <option value="" selected disabled>-- Sélectionner un emploi --</option>
                        @foreach($emplois as $emploi)
                            <option value="{{ $emploi->id }}" @selected(old('emploi_id') == $emploi->id)>
                                {{ $emploi->specialite->nom }} - {{ $emploi->type }} ({{ $emploi->annee_univ }})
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
                        <option value="" selected disabled>-- Sélectionner une matière --</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" @selected(old('matiere_id') == $matiere->id)>
                                {{ $matiere->nom }} - {{ $matiere->enseignant->nom ?? 'Non attribué' }}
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
                        <option value="" selected disabled>-- Sélectionner un jour --</option>
                        <option value="LUNDI" @selected(old('jour') == 'LUNDI')>Lundi</option>
                        <option value="MARDI" @selected(old('jour') == 'MARDI')>Mardi</option>
                        <option value="MERCREDI" @selected(old('jour') == 'MERCREDI')>Mercredi</option>
                        <option value="JEUDI" @selected(old('jour') == 'JEUDI')>Jeudi</option>
                        <option value="VENDREDI" @selected(old('jour') == 'VENDREDI')>Vendredi</option>
                        <option value="SAMEDI" @selected(old('jour') == 'SAMEDI')>Samedi</option>
                        <option value="DIMANCHE" @selected(old('jour') == 'DIMANCHE')>Dimanche</option>
                    </select>
                    @error('jour')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="heure_debut" class="form-label">Heure de début <span class="text-danger">*</span></label>
                    <input type="time" name="heure_debut" id="heure_debut"
                           class="form-control @error('heure_debut') is-invalid @enderror"
                           value="{{ old('heure_debut') }}" required>
                    @error('heure_debut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="heure_fin" class="form-label">Heure de fin <span class="text-danger">*</span></label>
                    <input type="time" name="heure_fin" id="heure_fin"
                           class="form-control @error('heure_fin') is-invalid @enderror"
                           value="{{ old('heure_fin') }}" required>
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
                           value="{{ old('salle') }}" required>
                    @error('salle')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="reset" class="btn btn-secondary me-3">
                    <i class="fas fa-undo me-2"></i> Réinitialiser
                </button>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i> Enregistrer
                </button>
                <a href="{{ route('seances.index') }}" class="btn btn-outline-danger px-4">
                    <i class="fas fa-times me-2"></i> Annuler
                </a>
            </div>
        </form>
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

// Vérification que l'heure de fin est après l'heure de début
document.getElementById('heure_fin').addEventListener('change', function() {
    const start = document.getElementById('heure_debut').value;
    const end = this.value;

    if (start && end && start >= end) {
        this.setCustomValidity('L\'heure de fin doit être après l\'heure de début');
    } else {
        this.setCustomValidity('');
    }
});

// Chargement dynamique des matières selon l'emploi sélectionné (optionnel)
document.getElementById('emploi_id').addEventListener('change', function() {
    const emploiId = this.value;
    const matiereSelect = document.getElementById('matiere_id');

    if (emploiId) {
        fetch(`/api/matieres-by-emploi/${emploiId}`)
            .then(response => response.json())
            .then(data => {
                matiereSelect.innerHTML = '<option value="" selected disabled>-- Sélectionner une matière --</option>';
                data.forEach(matiere => {
                    const option = document.createElement('option');
                    option.value = matiere.id;
                    option.textContent = `${matiere.nom} - ${matiere.enseignant.nom || 'Non attribué'}`;
                    matiereSelect.appendChild(option);
                });
            });
    }
});
</script>
@endsection
