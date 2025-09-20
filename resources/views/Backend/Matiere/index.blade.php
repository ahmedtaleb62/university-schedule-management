
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-book me-2"></i>Gestion des Matières</h4>
                <a href="{{ route('matieres.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-1"></i> Ajouter une matière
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
                            <th>Nom de la matière</th>
                            <th>Enseignant</th>
                            <th>Spécialité</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($matieres as $index => $matiere)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $matiere->nom }}</td>
                                <td>{{ $matiere->enseignant->nom ?? 'Non assigné' }}</td>
                                <td>{{ $matiere->specialite->nom ?? 'Non spécifiée' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('matieres.edit', $matiere->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                            Modifier
                                        </a>
                                        <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette matière ?')"
                                                    title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Aucune matière disponible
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
<script>
    // تفعيل أدوات التلميح
    $(document).ready(function(){
        $('[title]').tooltip();
    });

    // SweetAlert لتأكيد الحذف (اختياري)
    function confirmDelete(form) {
        Swal.fire({
            title: 'Confirmation',
            text: "Voulez-vous vraiment supprimer cette matière ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endsection
