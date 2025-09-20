
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap mr-2"></i>Ajouter une Nouvelle Spécialité
                    </h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('specialites.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="form-group mb-4">
                            <label for="nom" class="form-label fw-bold">Nom de la Spécialité</label>
                            <input type="text"
                                   class="form-control form-control-lg @error('nom') is-invalid @enderror"
                                   id="nom"
                                   name="nom"
                                   value="{{ old('nom') }}"
                                   placeholder="Entrez le nom de la spécialité"
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('specialites.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left mr-1"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        border: none;
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
        padding: 1.25rem 1.5rem;
    }

    .form-control-lg {
        padding: 0.75rem 1rem;
        font-size: 1.05rem;
    }

    .btn {
        padding: 0.5rem 1.25rem;
        font-weight: 500;
    }
</style>

<script>
    // Validation côté client
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>
@endsection
