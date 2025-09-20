


{{--

@section('content')
<div class="container">
    <h2 class="mb-4">جداول الجامعة حسب التخصص</h2>

    @foreach ($emplois as $emploi)
        <div class="mb-5">
            <h4>الجدول الزمني - {{ $emploi->specialite->nom }} ({{ $emploi->annee_univ }})</h4>
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>التوقيت</th>
                        @foreach(['LUNDI','MARDI','MERCREDI','JEUDI','VENDREDI','SAMEDI','DIMANCHE'] as $day)
                            <th>{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $heures = ['08:00-10:00','10:00-12:00','12:00-14:00','14:00-15:00','15:00-17:00','17:00-19:00','19:00-21:00'];
                    @endphp

                    @foreach ($heures as $heure)
                        @php
                            [$start, $end] = explode('-', $heure);
                        @endphp
                        <tr>
                            <td><strong>{{ $heure }}</strong></td>
                            @foreach(['LUNDI','MARDI','MERCREDI','JEUDI','VENDREDI','SAMEDI','DIMANCHE'] as $day)
                                <td>
                                    @if (isset($groupedSeances[$emploi->id][$start][$day]))
                                        @foreach ($groupedSeances[$emploi->id][$start][$day] as $seance)
                                            <div>
                                                <strong>{{ $seance->matiere->nom }}</strong><br>
                                                <small>{{ $seance->matiere->enseignant->nom }}</small><br>
                                                <span>Salle {{ $seance->salle }}</span>
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
@endsection --}}

{{-- @extends('Backend.includes.dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">جداول المحاضرات الجامعية</h2>

    @foreach ($emplois as $emploi)
        <div class="card mb-5">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    {{ $emploi->specialite->nom }} - {{ $emploi->annee_univ }}
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th width="20%">اليوم</th>
                                <th width="20%">التوقيت</th>
                                <th width="30%">المادة</th>
                                <th width="20%">الأستاذ</th>
                                <th width="10%">القاعة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emploi->seances as $seance)
                                <tr>
                                    <td>{{ trans('days.'.$seance->jour) }}</td>
                                    <td>{{ $seance->heure_debut }} - {{ $seance->heure_fin }}</td>
                                    <td>{{ $seance->matiere->nom ?? 'غير محدد' }}</td>
                                    <td>{{ $seance->matiere->enseignant->nom ?? 'غير محدد' }}</td>
                                    <td>{{ $seance->salle ?? 'غير محدد' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection --}}





@extends('Backend.includes.dashboard')

@section('content')
<h2 class="mb-4 text-center">Emploi du Temps Universitaire</h2>

<div class="container">
    <!-- Bouton de retour -->
    <div class="mb-4">
        <a href="{{route('emplois-du-temps.index')}}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i> Retour 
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






{{-- @extends('Backend.includes.dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">Emplois du temps</h2>

    @foreach ($emplois as $emploi)
        <div class="card mb-5">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    {{ $emploi->specialite->nom }} - {{ $emploi->annee_univ }}
                </h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="15%">Heure</th>
                                @foreach(['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI', 'DIMANCHE'] as $day)
                                    <th>{{ $day }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $timeSlots = [
                                    '08:00' => '08:00-10:00',
                                    '10:00' => '10:00-12:00',
                                    '12:00' => '12:00-14:00',
                                    '14:00' => '14:00-15:00',
                                    '15:00' => '15:00-17:00',
                                    '17:00' => '17:00-19:00',
                                    '19:00' => '19:00-21:00'
                                ];
                            @endphp

                            @foreach ($timeSlots as $startTime => $timeLabel)
                                <tr>
                                    <td class="align-middle"><strong>{{ $timeLabel }}</strong></td>

                                    @foreach(['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI', 'DIMANCHE'] as $day)
                                        <td class="align-middle">
                                            @php
                                                $seancesInSlot = $emploi->seances->filter(function($seance) use ($day, $startTime) {
                                                    return strtoupper(trim($seance->jour)) === $day &&
                                                           str_starts_with($seance->heure_debut, $startTime);
                                                });
                                            @endphp

                                            @if($seancesInSlot->isNotEmpty())
                                                @foreach($seancesInSlot as $seance)
                                                    <div class="p-2 mb-2 bg-light rounded border">
                                                        <div class="fw-bold">{{ $seance->matiere->nom ?? 'Non défini' }}</div>
                                                        <div class="text-muted small">{{ optional($seance->matiere->enseignant)->nom ?? 'Non défini' }}</div>
                                                        <div class="badge bg-secondary">Salle {{ $seance->salle ?? 'N/A' }}</div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection --}}

