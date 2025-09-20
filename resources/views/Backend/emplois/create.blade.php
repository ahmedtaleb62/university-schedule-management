@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Créer un nouvel emploi du temps</h2>
                <a href="{{ route('emplois-du-temps.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                </a>
            </div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('emplois-du-temps.store') }}" class="needs-validation" novalidate>
                @csrf

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label for="specialite_id" class="form-label">Spécialité <span class="text-danger">*</span></label>
                        <select name="specialite_id" id="specialite_id"
                                class="form-select @error('specialite_id') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Sélectionnez une spécialité --</option>
                            @foreach($specialites as $specialite)
                                <option value="{{ $specialite->id }}" @selected(old('specialite_id') == $specialite->id)>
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
                            <option value="" selected disabled>-- Sélectionnez un semestre --</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}" @selected(old('semestre') == $i)>Semestre {{ $i }}</option>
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
                               value="{{ old('annee_univ') }}"
                               placeholder="Ex: 2023-2024" required>
                        @error('annee_univ')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="type"
                                class="form-select @error('type') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Sélectionnez un type --</option>
                            <option value="cours" @selected(old('type') == 'cours')>Cours</option>
                            <option value="test" @selected(old('type') == 'test')>Test</option>
                            <option value="examen" @selected(old('type') == 'examen')>Examen</option>
                            <option value="rattrapage" @selected(old('type') == 'rattrapage')>Rattrapage</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section pour les séances (optionnelle) -->
                <div class="row mb-4" id="seances-section" style="display: none;">
                    <div class="col-12">
                        <h5 class="mb-3">Ajouter des séances</h5>
                        <div id="seances-container">
                            <!-- Les séances seront ajoutées dynamiquement ici -->
                        </div>
                        <button type="button" id="add-seance" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-plus me-1"></i> Ajouter une séance
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-secondary me-3">
                        <i class="fas fa-undo me-2"></i> Réinitialiser
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Enregistrer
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
})()

// Gestion dynamique des séances (optionnel)
document.addEventListener('DOMContentLoaded', function() {
    const addSeanceBtn = document.getElementById('add-seance');
    const seancesContainer = document.getElementById('seances-container');
    const seancesSection = document.getElementById('seances-section');

    // Afficher la section des séances quand une spécialité est sélectionnée
    document.getElementById('specialite_id').addEventListener('change', function() {
        if(this.value) {
            seancesSection.style.display = 'block';
        } else {
            seancesSection.style.display = 'none';
        }
    });

    // Ajouter une séance
    if(addSeanceBtn) {
        addSeanceBtn.addEventListener('click', function() {
            const seanceIndex = seancesContainer.children.length;
            const seanceHTML = `
                <div class="card mb-3 seance-item">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Jour</label>
                                <select name="seances[${seanceIndex}][jour]" class="form-select">
                                    <option value="LUNDI">Lundi</option>
                                    <option value="MARDI">Mardi</option>
                                    <option value="MERCREDI">Mercredi</option>
                                    <option value="JEUDI">Jeudi</option>
                                    <option value="VENDREDI">Vendredi</option>
                                    <option value="SAMEDI">Samedi</option>
                                    <option value="DIMANCHE">Dimanche</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Heure début</label>
                                <input type="time" name="seances[${seanceIndex}][heure_debut]" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Heure fin</label>
                                <input type="time" name="seances[${seanceIndex}][heure_fin]" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Matière</label>
                                <select name="seances[${seanceIndex}][matiere_id]" class="form-select">
                                    <option value="">-- Sélectionnez --</option>
                                    @foreach($matieres as $matiere)
                                        <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-seance">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            seancesContainer.insertAdjacentHTML('beforeend', seanceHTML);
        });
    }

    // Supprimer une séance
    seancesContainer.addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-seance')) {
            e.target.closest('.seance-item').remove();
        }
    });
});
</script>
@endsection
