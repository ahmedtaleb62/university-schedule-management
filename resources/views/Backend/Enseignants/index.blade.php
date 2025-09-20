<!-- resources/views/enseignant/matieres/index.blade.php -->
@extends('Backend.Enseignants.dashboard')

@section('content')
<div class="container py-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-book-open me-2"></i>
                Mes Matières Enseignées
            </h4>
        </div>

        <div class="card-body">
            @if($matieres->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="25%">Matière</th>
                                <th width="35%">Description</th>
                                <th width="20%">Spécialité</th>
                                <th width="10%">Étudiants</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matieres as $matiere)
                            <tr>
                                <td>
                                    <strong>{{ $matiere->nom }}</strong>
                                </td>
                                <td>{{ $matiere->description ?: 'Aucune description' }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $matiere->specialite->nom ?? 'Générale' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $matiere->etudiants_count ?? 0 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex">
                                       
                                        <form action="{{ route('enseignant.matieres.destroy', $matiere->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette matière?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center py-4">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>Aucune matière assignée actuellement</h5>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
        transition: background-color 0.3s ease;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.35em 0.65em;
    }

    .card {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
</style>
