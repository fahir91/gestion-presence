@extends('layouts.app')
@section('title', 'Mon tableau de bord')

@section('content')
<div class="topbar">
    <div>
        <h2>Bienvenue, {{ auth()->user()->name }} !</h2>
        <p>{{ auth()->user()->classe?->nom ?? '—' }} — {{ now()->format('d/m/Y') }}</p>
    </div>
</div>

@php
    $presences = \App\Models\Presence::where('etudiant_id', auth()->id())
                    ->with('matiere')
                    ->get();
    $total     = $presences->count();
    $present   = $presences->where('statut','present')->count();
    $absent    = $presences->where('statut','absent')->count();
    $justifie  = $presences->where('statut','justifie')->count();
    $taux      = $total > 0 ? round($present / $total * 100) : 0;
@endphp

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card" style="--accent-bg:rgba(46,125,82,0.08)">
        <div class="stat-label">Taux de présence</div>
        <div class="stat-value">{{ $taux }}<span>%</span></div>
        <div class="stat-trend {{ $taux >= 75 ? 'up' : 'down' }}">
            {{ $taux >= 75 ? '↑ Bon' : '↓ À améliorer' }}
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Séances suivies</div>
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

<!-- PRÉSENCES PAR MATIÈRE -->
@php $parMatiere = $presences->groupBy('matiere_id'); @endphp

@if($parMatiere->count() > 0)
<div class="card">
    <div class="card-header">
        <div class="card-title">Mes présences par matière</div>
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

<!-- RÉSUMÉ RAPIDE -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Résumé rapide</div>
        <a href="{{ route('presences.moi') }}" class="btn btn-outline btn-sm">Voir mes absences →</a>
    </div>
    <div class="card-body">
        @if($absent === 0 && $justifie === 0)
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                <p style="font-size:15px;font-weight:600;color:var(--navy);margin-bottom:4px">Aucune absence !</p>
                <p>Félicitations, vous êtes présent à tous vos cours.</p>
            </div>
        @else
            <p style="font-size:14px;color:var(--gray-600);line-height:1.8">
                Vous avez
                <strong style="color:var(--red)">{{ $absent }}</strong> absence(s)
                et
                <strong style="color:var(--orange)">{{ $justifie }}</strong> justifié(s)
                ce semestre.
                <br>
                <a href="{{ route('presences.moi') }}" style="color:var(--navy);font-weight:600">
                    Voir le détail complet →
                </a>
            </p>
        @endif
    </div>
</div>

@endsection