
{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du Temps Universitaire</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .card-header {
            font-weight: 600;
        }
        .table th {
            background-color: #f1f5f9;
            font-weight: 600;
        }
        .no-emploi {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    <div class="container">


        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



        @foreach ($emplois as $emploi)
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        {{ $emploi->specialite->nom }} - {{ $emploi->annee_univ }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-light">
                                <tr>
                                    <th width="20%" class="align-middle">Jour</th>
                                    <th width="20%" class="align-middle">Heure</th>
                                    <th width="30%" class="align-middle">Matière</th>
                                    <th width="20%" class="align-middle">Enseignant</th>
                                    <th width="10%" class="align-middle">Salle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($emploi->seances as $seance)
                                    <tr>
                                        <td>{{ trans('days.'.$seance->jour) }}</td>
                                        <td>{{ $seance->heure_debut }} - {{ $seance->heure_fin }}</td>
                                        <td>{{ $seance->matiere->nom ?? 'Non défini' }}</td>
                                        <td>{{ $seance->matiere->enseignant->nom ?? 'Non défini' }}</td>
                                        <td>{{ $seance->salle ?? 'Non défini' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Font Awesome للرموز -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du Temps Universitaire</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .card-header {
            font-weight: 600;
        }
        .table th {
            background-color: #f1f5f9;
            font-weight: 600;
        }
        .no-emploi {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center">Emploi du Temps Universitaire</h2>


        <div class="mb-4">
            <a href="{{route('index')}}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Retour au site
            </a>
        </div>



        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($emplois->isEmpty())
        <div class="no-emploi">
            <i class="fas fa-calendar-times fa-3x mb-3"></i>
            <p>Aucun emploi du temps disponible</p>
        </div>
        @else
            @foreach ($emplois as $emploi)
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        {{ $emploi->specialite->nom }} - {{ $emploi->annee_univ }} - {{ $emploi->type }}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="table-light">
                                <tr>
                                    <th width="20%" class="align-middle">Jour</th>
                                    <th width="20%" class="align-middle">Heure</th>
                                    <th width="30%" class="align-middle">Matière</th>
                                    <th width="20%" class="align-middle">Enseignant</th>
                                    <th width="10%" class="align-middle">Salle</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($emploi->seances as $seance)
                                    <tr>
                                        <td>{{ trans('days.'.$seance->jour) }}</td>
                                        <td>{{ $seance->heure_debut }} - {{ $seance->heure_fin }}</td>
                                        <td>{{ $seance->matiere->nom ?? 'Non défini' }}</td>
                                        <td>{{ $seance->matiere->enseignant->nom ?? 'Non défini' }}</td>
                                        <td>{{ $seance->salle ?? 'Non défini' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-muted">Aucune séance programmée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
