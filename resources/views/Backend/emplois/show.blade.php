
@extends('Backend.includes.dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-calendar-alt me-2"></i>
                Emploi du temps: {{ $emploi->specialite->nom }}
                ({{ $emploi->type }} - {{ $emploi->annee_univ }})
            </h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Heure</th>
                            @foreach(['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'] as $day)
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
                                '14:00' => '14:00-16:00',
                                '16:00' => '16:00-18:00'
                            ];
                        @endphp

                        @foreach($timeSlots as $start => $timeRange)
                            <tr>
                                <td>{{ $timeRange }}</td>
                                @foreach(['LUNDI', 'MARDI', 'MERCREDI', 'JEUDI', 'VENDREDI', 'SAMEDI'] as $day)
                                    <td>
                                        @if(isset($seancesGrouped[$day][$start]))
                                            @foreach($seancesGrouped[$day][$start] as $seance)
                                                <div class="p-2 mb-2 bg-light rounded border">
                                                    <strong>{{ $seance->matiere->nom }}</strong><br>
                                                    <small>{{ $seance->matiere->enseignant->nom }}</small><br>
                                                    <span class="badge bg-secondary">{{ $seance->salle }}</span>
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

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('emplois-du-temps.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
