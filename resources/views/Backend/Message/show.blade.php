@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0">
                <i class="fas fa-envelope-open-text mr-2"></i>Détails du Message
            </h5>
            <a href="{{ route('contact-messages.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Retour
            </a>
        </div>

        <div class="card-body">
            <!-- En-tête avec bouton "Marquer comme lu/non lu" -->
        

            <div class="row mb-4">
                <!-- Informations de l'expéditeur -->
                <div class="col-md-6">
                    <div class="card border-primary">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-user-circle mr-2 text-primary"></i>Informations de l'Expéditeur
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle bg-primary text-white mr-3">
                                    {{ strtoupper(substr($contact->prenom, 0, 1)) }}{{ strtoupper(substr($contact->nom, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $contact->prenom }} {{ $contact->nom }}</h5>
                                    <div class="text-muted small">
                                        @if($contact->telephone)
                                        <i class="fas fa-phone mr-1"></i>{{ $contact->telephone }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong><i class="fas fa-envelope mr-2 text-primary"></i>Email:</strong>
                                    <a href="mailto:{{ $contact->email }}" class="text-primary">
                                        {{ $contact->email }}
                                    </a>
                                </li>
                                @if($contact->telephone)
                                <li class="mb-2">
                                    <strong><i class="fas fa-phone mr-2 text-primary"></i>Téléphone:</strong>
                                    <a href="tel:{{ $contact->telephone }}" class="text-primary">
                                        {{ $contact->telephone }}
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Métadonnées du message -->
                <div class="col-md-6">
                    <div class="card border-info">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle mr-2 text-info"></i>Métadonnées du Message
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong><i class="fas fa-tag mr-2 text-info"></i>Sujet:</strong>
                                    <span class="badge badge-info">{{ $contact->sujet }}</span>
                                </li>
                                <li class="mb-2">

                                </li>
                                <li class="mb-2">
                                    <strong><i class="fas fa-check-circle mr-2 text-info"></i>Statut:</strong>
                                    @if($contact->is_read)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check mr-1"></i>Lu
                                    </span>
                                    @else
                                    <span class="badge badge-warning pulse-effect">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Non lu
                                    </span>
                                    @endif
                                </li>
                                <li class="mb-2">
                                    <strong><i class="fas fa-shield-alt mr-2 text-info"></i>RGPD:</strong>
                                    @if($contact->consentement_rgpd)
                                    <span class="badge badge-success">Consentement donné</span>
                                    @else
                                    <span class="badge badge-danger">Non spécifié</span>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu du message -->
            <div class="card mt-4 border-secondary">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-align-left mr-2 text-secondary"></i>Contenu du Message
                    </h5>
                </div>
                <div class="card-body">
                    <div class="message-content p-4 bg-white rounded border">
                        {!! nl2br(e($contact->message)) !!}
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-4 d-flex justify-content-between">
                <div>
                    <form action="{{ route('contact-messages.destroy', $contact->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash mr-1"></i> Supprimer
                        </button>
                    </form>
                </div>
                <div>


                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmation de suppression</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous certain de vouloir supprimer définitivement ce message de <strong>{{ $contact->prenom }} {{ $contact->nom }}</strong> ?</p>
                <p class="text-danger"><small>Cette action est irréversible.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <form action="{{ route('contact-messages.destroy', $contact) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
    }
    .message-content {
        white-space: pre-line;
        line-height: 1.8;
    }
    .pulse-effect {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>

<script>
    $(document).ready(function(){
        // Initialisation des tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Pré-remplissage du sujet dans le mail de réponse
        $('.reply-btn').click(function() {
            var subject = "RE: {{ $contact->sujet }}";
            var body = "\n\n----------------------------------\n";
            body += "Message original:\n";
            body += "{{ $contact->message }}\n";
            $(this).attr('href', 'mailto:{{ $contact->email }}?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body));
        });
    });
</script>
@endsection
