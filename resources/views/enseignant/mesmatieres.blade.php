@extends('layouts.app')
@section('title', 'Mes matières')

@section('content')
<div class="topbar">
    <div>
        <h2>Mes matières</h2>
        <p>{{ $matieres->count() }} matière(s) assignée(s)</p>
    </div>
</div>

@if($matieres->isEmpty())
    <div class="card">
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>
            <p>Aucune matière ne vous est assignée pour le moment.</p>
        </div>
    </div>
@else
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
        @foreach($matieres as $m)
            @php
                $presences = \App\Models\Presence::where('matiere_id', $m->id)->get();
                $total = $presences->count();
                $taux  = $total > 0 ? round($presences->where('statut','present')->count() / $total * 100) : 0;
                $seances = $presences->groupBy('date')->count();
                $etudiants = $m->classe?->etudiants ?? collect();
            @endphp
            <div class="card">
                <div class="card-body">
                    <div style="font-size:12px;color:var(--gray-400);margin-bottom:6px;text-transform:uppercase;letter-spacing:.04em">
                        {{ $m->classe?->nom ?? 'Aucune classe' }}
                    </div>
                    <div style="font-size:18px;font-weight:700;color:var(--navy);margin-bottom:12px">
                        {{ $m->nom }}
                    </div>

                    <div style="display:flex;justify-content:space-between;margin-bottom:14px">
                        <div style="text-align:center">
                            <div style="font-size:20px;font-weight:700;color:var(--navy)">{{ $etudiants->count() }}</div>
                            <div style="font-size:11px;color:var(--gray-400)">Étudiants</div>
                        </div>
                        <div style="text-align:center">
                            <div style="font-size:20px;font-weight:700;color:var(--navy)">{{ $seances }}</div>
                            <div style="font-size:11px;color:var(--gray-400)">Séances</div>
                        </div>
                        <div style="text-align:center">
                            <div style="font-size:20px;font-weight:700;color:{{ $taux >= 75 ? 'var(--green)' : ($taux >= 50 ? 'var(--gold)' : 'var(--red)') }}">{{ $taux }}%</div>
                            <div style="font-size:11px;color:var(--gray-400)">Présence</div>
                        </div>
                    </div>

                    <div class="chart-bar-track" style="margin-bottom:14px">
                        <div class="chart-bar-fill {{ $taux >= 75 ? 'bar-green' : ($taux >= 50 ? 'bar-gold' : 'bar-red') }}"
                             data-width="{{ $taux }}" style="width:0%"></div>
                    </div>

                    <a href="{{ route('enseignant.presences.index', ['matiere_id' => $m->id]) }}"
                       class="btn btn-primary" style="width:100%;justify-content:center">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Gérer les présences
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection