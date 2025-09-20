@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Gestion des Séances</h4>
                <a href="{{ route('seances.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i> Ajouter une séance
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>Jour</th>
                            <th>Créneau horaire</th>
                            <th>Matière</th>
                            <th>Enseignant</th>
                            <th>Salle</th>
                            <th width="12%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($seances as $index => $seance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @switch($seance->jour)
                                        @case('LUNDI') Lundi @break
                                        @case('MARDI') Mardi @break
                                        @case('MERCREDI') Mercredi @break
                                        @case('JEUDI') Jeudi @break
                                        @case('VENDREDI') Vendredi @break
                                        @case('SAMEDI') Samedi @break
                                        @case('DIMANCHE') Dimanche @break
                                    @endswitch
                                </td>
                                <td>{{ $seance->heure_debut }} - {{ $seance->heure_fin }}</td>
                                <td>{{ $seance->matiere->nom ?? 'N/A' }}</td>
                                <td>{{ $seance->matiere->enseignant->nom ?? 'N/A' }}</td>
                                <td>{{ $seance->salle }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('seances.edit', $seance->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('seances.destroy', $seance->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette séance ?')"
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Aucune séance disponible
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .gap-2 > * {
        margin-right: 0.5rem;
    }
    .gap-2 > *:last-child {
        margin-right: 0;
    }
</style>
@endsection

@section('scripts')
@if(session('success'))
<script>
    // Notification Toast pour le succès
    document.addEventListener('DOMContentLoaded', function() {
        const toast = new bootstrap.Toast(document.getElementById('notificationToast'));
        toast.show();
    });
</script>
@endif
@endsection
