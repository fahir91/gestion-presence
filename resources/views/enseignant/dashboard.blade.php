@extends('layouts.app')
@section('title', 'Tableau de bord Enseignant')

@section('content')
<div class="topbar">
    <div>
        <h2>Bienvenue, {{ auth()->user()->name }} !</h2>
        <p>{{ now()->format('d/m/Y') }}</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('mes.matieres') }}" class="btn btn-primary">
            Mes matières
        </a>
    </div>
</div>

@php
$matieres = \App\Models\Matiere::where('enseignant_id', auth()->id())
->with(['presences','classe'])
->get();
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Mes matières</div>
        <div class="stat-value">{{ $matieres->count() }}</div>
        <div class="stat-trend">Ce semestre</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(46,125,82,0.08)">
        <div class="stat-label">Taux de présence</div>
        @php
        $allP = $matieres->flatMap->presences;
        $taux = $allP->count() > 0 ? round($allP->where('statut','present')->count() / $allP->count() * 100) : 0;
        @endphp
        <div class="stat-value">{{ $taux }}<span>%</span></div>
        <div class="stat-trend up">Mes cours</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(184,50,50,0.06)">
        <div class="stat-label">Absences</div>
        <div class="stat-value">{{ $allP->where('statut','absent')->count() }}</div>
        <div class="stat-trend">Sur mes cours</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(192,96,32,0.06)">
        <div class="stat-label">Justifiés</div>
        <div class="stat-value">{{ $allP->where('statut','justifie')->count() }}</div>
        <div class="stat-trend">Ce semestre</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Mes matières</div>
        <a href="{{ route('mes.matieres') }}" class="btn btn-outline btn-sm">Voir tout</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>Classe</th>
                <th>Séances</th>
                <th>Taux présence</th>
                
            </tr>
        </thead>
        <tbody>
            @forelse($matieres as $m)
            @php
            $total = $m->presences->count();
            $t = $total > 0 ? round($m->presences->where('statut','present')->count() / $total * 100) : 0;
            $seances = $m->presences->groupBy('date')->count();
            @endphp
            <tr>
                <td><strong>{{ $m->nom }}</strong></td>
                <td>{{ $m->classe?->nom ?? '—' }}</td>
                <td>{{ $seances }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ url('enseignant/presences?matiere_id=' . $m->id) }}"
                            class="btn btn-sm btn-outline">Voir</a>
                        <a href="{{ url('enseignant/presences/create/' . $m->id) }}"
                            class="btn btn-sm btn-primary">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                            Prendre présence
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:24px;color:var(--gray-400)">
                    Aucune matière assignée.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection