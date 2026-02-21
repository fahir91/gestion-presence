@extends('layouts.app')
@section('title', 'Mes présences')

@section('content')
<div class="topbar">
    <div>
        <h2>Mes présences</h2>
        <p>{{ auth()->user()->name }} — {{ auth()->user()->classe?->nom ?? '—' }}</p>
    </div>
</div>

@php
    $total     = $presences->count();
    $present   = $presences->where('statut','present')->count();
    $absent    = $presences->where('statut','absent')->count();
    $justifie  = $presences->where('statut','justifie')->count();
    $taux      = $total > 0 ? round($present / $total * 100) : 0;
@endphp

<!-- STATS -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card" style="--accent-bg:rgba(46,125,82,0.08)">
        <div class="stat-label">Taux de présence</div>
        <div class="stat-value">{{ $taux }}<span>%</span></div>
        <div class="stat-trend {{ $taux >= 75 ? 'up' : 'down' }}">
            {{ $taux >= 75 ? '↑ Bon' : '↓ À améliorer' }}
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total séances</div>
        <div class="stat-value">{{ $total }}</div>
        <div class="stat-trend">Ce semestre</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(184,50,50,0.06)">
        <div class="stat-label">Absences</div>
        <div class="stat-value">{{ $absent }}</div>
        <div class="stat-trend down">{{ $absent > 3 ? '⚠ Attention' : '' }}</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(192,96,32,0.06)">
        <div class="stat-label">Justifiés</div>
        <div class="stat-value">{{ $justifie }}</div>
        <div class="stat-trend">Ce semestre</div>
    </div>
</div>

<!-- GRAPHIQUE PAR MATIÈRE -->
@php
    $parMatiere = $presences->groupBy('matiere_id');
@endphp

@if($parMatiere->count() > 0)
<div class="card" style="margin-top:20px">
    <div class="card-header">
        <div class="card-title">Présences par matière</div>
    </div>
    <div class="card-body">
        @foreach($parMatiere as $matiereId => $pres)
            @php
                $matNom = $pres->first()->matiere?->nom ?? 'Matière #'.$matiereId;
                $t = $pres->count() > 0 ? round($pres->where('statut','present')->count() / $pres->count() * 100) : 0;
            @endphp
            <div class="chart-bar-group">
                <div class="chart-bar-label">
                    <span>{{ $matNom }}</span>
                    <span style="color:var(--gray-400)">{{ $t }}%</span>
                </div>
                <div class="chart-bar-track">
                    <div class="chart-bar-fill {{ $t >= 75 ? 'bar-green' : ($t >= 50 ? 'bar-gold' : 'bar-red') }}"
                         data-width="{{ $t }}" style="width:0%"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- DÉTAIL ABSENCES SEULEMENT -->
@php $absences = $presences->whereIn('statut',['absent','justifie'])->sortByDesc('date'); @endphp

<div class="card" style="margin-top:20px">
    <div class="card-header">
        <div class="card-title">Mes absences & justifiés</div>
        <div class="card-subtitle">{{ $absences->count() }} enregistrement(s)</div>
    </div>
    @if($absences->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            <p style="font-size:15px;font-weight:600;color:var(--navy);margin-bottom:4px">Aucune absence !</p>
            <p>Félicitations, vous êtes présent à tous vos cours.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Matière</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absences as $p)
                    <tr>
                        <td><strong>{{ $p->matiere?->nom ?? '—' }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($p->date)->format('d/m/Y') }}</td>
                        <td>
                            @if($p->statut === 'absent')
                                <span class="badge badge-absent">Absent</span>
                            @else
                                <span class="badge badge-justified">Justifié</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection