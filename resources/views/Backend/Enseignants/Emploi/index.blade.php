
@extends('Backend.Enseignants.dashboard')


@section('content')
<h2 class="mb-4 text-center">Emploi du Temps Universitaire</h2>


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
@endsection
