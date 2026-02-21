@extends('layouts.app')
@section('title', 'Présences — ' . $matiere->nom)

@section('content')
<div class="topbar">
    <div>
        <h2>{{ $matiere->nom }}</h2>
        <p>{{ $matiere->classe?->nom ?? '—' }} · {{ $etudiants->count() }} étudiant(s)</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('mes.matieres') }}" class="btn btn-outline">← Mes matières</a>
        <a href="{{ route('enseignant.presences.create', $matiere->id) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            Prendre présence aujourd'hui
        </a>
    </div>
</div>

{{-- RÉSUMÉ STATS --}}
@php
    $presences = \App\Models\Presence::where('matiere_id', $matiere->id)->get();
    $seances   = $presences->groupBy('date')->keys()->sortDesc();
    $total     = $presences->count();
    $taux      = $total > 0 ? round($presences->where('statut','present')->count() / $total * 100) : 0;
@endphp

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
    <div class="stat-card" style="--accent-bg:rgba(46,125,82,0.08)">
        <div class="stat-label">Taux de présence</div>
        <div class="stat-value">{{ $taux }}<span>%</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Séances</div>
        <div class="stat-value">{{ $seances->count() }}</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(184,50,50,0.06)">
        <div class="stat-label">Absences</div>
        <div class="stat-value">{{ $presences->where('statut','absent')->count() }}</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(192,96,32,0.06)">
        <div class="stat-label">Justifiés</div>
        <div class="stat-value">{{ $presences->where('statut','justifie')->count() }}</div>
    </div>
</div>

{{-- TABLEAU PAR ÉTUDIANT --}}
<div class="card">
    <div class="card-header">
        <div class="card-title">Feuille de présence</div>
        <div class="card-subtitle">{{ $seances->count() }} séance(s) enregistrée(s)</div>
    </div>
    @if($seances->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/></svg>
            <p>Aucune séance enregistrée. Commencez par prendre la présence !</p>
        </div>
    @else
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        @foreach($seances as $date)
                            <th>{{ \Carbon\Carbon::parse($date)->format('d/m') }}</th>
                        @endforeach
                        <th>Absences</th>
                        <th>Justifiés</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etu)
                        @php
                            $nbAbs = 0; $nbJus = 0;
                        @endphp
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar-sm" style="background:var(--gray-100);color:var(--gray-600)">
                                        {{ strtoupper(substr($etu->name,0,2)) }}
                                    </div>
                                    {{ $etu->name }}
                                </div>
                            </td>
                            @foreach($seances as $date)
                                @php
                                    $p = $presences->where('etudiant_id', $etu->id)
                                                   ->where('date', $date)->first();
                                    if($p && $p->statut === 'absent')  $nbAbs++;
                                    if($p && $p->statut === 'justifie') $nbJus++;
                                @endphp
                                <td>
                                    @if(!$p)
                                        <span style="color:var(--gray-200)">—</span>
                                    @elseif($p->statut === 'present')
                                        <span class="badge badge-present">P</span>
                                    @elseif($p->statut === 'absent')
                                        <span class="badge badge-absent">A</span>
                                    @else
                                        <span class="badge badge-justified">J</span>
                                    @endif
                                </td>
                            @endforeach
                            <td>
                                @php $couleur = $nbAbs > 2 ? 'var(--red)' : 'var(--navy)'; @endphp
                                <strong style="color:{{ $couleur }}">{{ $nbAbs }}</strong>
                            </td>
                            <td>
                                <span style="color:var(--orange)">{{ $nbJus }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection