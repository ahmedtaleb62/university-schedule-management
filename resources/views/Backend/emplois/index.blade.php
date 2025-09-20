
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Gestion des emplois du temps</h4>
                <a href="{{ route('emplois-du-temps.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i> Créer un emploi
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
                            <th>Spécialité</th>
                            <th>Type</th>
                            <th>Année universitaire</th>
                            <th>Semestre</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($emplois as $index => $emploi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $emploi->specialite->nom }}</td>
                                <td>
                                    @switch($emploi->type)
                                        @case('cours') Cours @break
                                        @case('test') Test @break
                                        @case('examen') Examen @break
                                        @case('rattrapage') Rattrapage @break
                                        @default {{ $emploi->type }}
                                    @endswitch
                                </td>
                                <td>{{ $emploi->annee_univ }}</td>
                                <td>Semestre {{ $emploi->semestre }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('emplois-du-temps.show', $emploi->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('emplois-du-temps.edit', $emploi->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('emplois-du-temps.destroy', $emploi->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet emploi du temps ?')"
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Aucun emploi du temps disponible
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
