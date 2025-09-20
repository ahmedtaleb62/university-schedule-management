@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="m-0">
                    <i class="fas fa-envelope-open-text mr-2"></i>Gestion des Messages
                </h5>
                <div>
                    <span class="badge badge-dark">
                        {{ $messages->total() }} message(s)
                    </span>
                </div>
            </div>

            <!-- Barre d'outils -->
            {{-- <div class="row mt-3">

                <div class="col-md-8">
                    <form method="GET" class="form-inline float-right">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Rechercher..." value="{{ request('search') }}">
                            <select name="status" class="form-control form-control-sm ml-2">
                                <option value="">Tous les statuts</option>
                                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Non lus</option>
                                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Lus</option>
                            </select>
                            <div class="input-group-append">
                                <button class="btn btn-primary btn-sm" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div> --}}
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">Expéditeur</th>
                            <th width="20%">Email</th>
                            <th width="20%">Sujet</th>
                            <th width="15%">Date</th>
                            <th width="10%">Statut</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'bg-new-message' }}">
                            <td>{{ $loop->iteration + ($messages->currentPage() - 1) * $messages->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-primary text-white mr-2">
                                        {{ strtoupper(substr($message->prenom, 0, 1)) }}{{ strtoupper(substr($message->nom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $message->prenom }} {{ $message->nom }}</strong>
                                        @if($message->telephone)
                                        <div class="text-muted small">
                                            <i class="fas fa-phone mr-1"></i>{{ $message->telephone }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="mailto:{{ $message->email }}" class="text-primary">
                                    {{ $message->email }}
                                </a>
                            </td>
                            <td>{{ Str::limit($message->sujet, 30) }}</td>
                            <td>
                                <span class="badge badge-dark">
                                    {{ $message->created_at->format('d/m/Y') }}
                                </span>
                                <div class="text-muted small">
                                    {{ $message->created_at->format('H:i') }}
                                </div>
                            </td>
                            <td>
                                @if($message->is_read)
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle mr-1"></i>Lu
                                </span>
                                @else
                                <span class="badge badge-warning pulse-effect">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Nouveau
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('contact-messages.show', $message) }}"
                                       class="btn btn-primary" title="Voir"
                                       data-toggle="tooltip">
                                       <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger"
                                            title="Supprimer"
                                            data-toggle="modal"
                                            data-target="#deleteModal{{ $message->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de suppression -->
                                <div class="modal fade" id="deleteModal{{ $message->id }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Confirmer la suppression</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span class="text-white">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Êtes-vous sûr de vouloir supprimer ce message de <strong>{{ $message->prenom }} {{ $message->nom }}</strong> ?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ route('contact-messages.destroy', $message) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucun message trouvé</h5>
                                @if(request()->has('search') || request()->has('status'))
                                <a href="{{ route('contact-messages.index') }}" class="btn btn-sm btn-primary mt-2">
                                    <i class="fas fa-times mr-1"></i> Réinitialiser les filtres
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($messages->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="small text-muted">
                        Affichage de {{ $messages->firstItem() }} à {{ $messages->lastItem() }} sur {{ $messages->total() }} messages
                    </div>
                    <div>
                        {{ $messages->withQueryString()->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .bg-new-message {
        background-color: #f8f9fa;
        border-left: 4px solid #ffc107;
    }
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .pulse-effect {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
</style>

<script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
