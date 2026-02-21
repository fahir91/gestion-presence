@extends('layouts.app')
@section('title', 'Tableau de bord Admin')

@section('content')
<div class="topbar">
    <div>
        <h2>Tableau de bord</h2>
        <p>Vue d'ensemble — {{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z"/></svg>
            Ajouter utilisateur
        </a>
    </div>
</div>

@php
    $totalEtudiants  = \App\Models\User::where('role','etudiant')->count();
    $totalEnseignants = \App\Models\User::where('role','enseignant')->count();
    $totalClasses    = \App\Models\Classe::count();
    $totalMatieres   = \App\Models\Matiere::count();
    $totalPresences  = \App\Models\Presence::count();
    $totalAbsents    = \App\Models\Presence::where('statut','absent')->count();
    $tauxPresence    = $totalPresences > 0
        ? round(\App\Models\Presence::where('statut','present')->count() / $totalPresences * 100)
        : 0;
@endphp

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card" style="--accent-bg:rgba(46,125,82,0.08)">
        <div class="stat-label">Taux de présence</div>
        <div class="stat-value">{{ $tauxPresence }}<span>%</span></div>
        <div class="stat-trend {{ $tauxPresence >= 75 ? 'up' : 'down' }}">Global</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(184,50,50,0.06)">
        <div class="stat-label">Absences</div>
        <div class="stat-value">{{ $totalAbsents }}</div>
        <div class="stat-trend">Ce semestre</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(26,39,68,0.06)">
        <div class="stat-label">Étudiants</div>
        <div class="stat-value">{{ $totalEtudiants }}</div>
        <div class="stat-trend">{{ $totalClasses }} classe(s)</div>
    </div>
    <div class="stat-card" style="--accent-bg:rgba(201,168,76,0.08)">
        <div class="stat-label">Enseignants</div>
        <div class="stat-value">{{ $totalEnseignants }}</div>
        <div class="stat-trend">{{ $totalMatieres }} matière(s)</div>
    </div>
</div>

<!-- GRAPHIQUES -->
<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Présences par matière</div>
                <div class="card-subtitle">Taux de présence global</div>
            </div>
        </div>
        <div class="card-body">
            @php $matieres = \App\Models\Matiere::with('presences')->get(); @endphp
            @forelse($matieres as $m)
                @php
                    $total = $m->presences->count();
                    $t = $total > 0 ? round($m->presences->where('statut','present')->count() / $total * 100) : 0;
                @endphp
                <div class="chart-bar-group">
                    <div class="chart-bar-label">
                        <span>{{ $m->nom }}</span>
                        <span style="color:var(--gray-400)">{{ $t }}%</span>
                    </div>
                    <div class="chart-bar-track">
                        <div class="chart-bar-fill {{ $t >= 75 ? 'bar-green' : ($t >= 50 ? 'bar-gold' : 'bar-red') }}"
                             data-width="{{ $t }}" style="width:0%"></div>
                    </div>
                </div>
            @empty
                <p style="color:var(--gray-400);font-size:13px">Aucune matière enregistrée.</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Répartition des statuts</div>
                <div class="card-subtitle">Sur toutes les séances</div>
            </div>
        </div>
        <div class="card-body">
            @php
                $present   = \App\Models\Presence::where('statut','present')->count();
                $absent    = \App\Models\Presence::where('statut','absent')->count();
                $justifie  = \App\Models\Presence::where('statut','justifie')->count();
                $tot       = max($present + $absent + $justifie, 1);
                $pPr = round($present  / $tot * 100);
                $pAb = round($absent   / $tot * 100);
                $pJu = round($justifie / $tot * 100);
                $circ = 2 * M_PI * 58;
                $offset = 0;
                $segs = [
                    ['pct'=>$pPr,'col'=>'#2e7d52'],
                    ['pct'=>$pAb,'col'=>'#b83232'],
                    ['pct'=>$pJu,'col'=>'#c06020'],
                ];
            @endphp
            <div style="display:flex;align-items:center;gap:24px">
                <svg width="140" height="140" viewBox="0 0 140 140" style="flex-shrink:0">
                    <circle cx="70" cy="70" r="58" fill="none" stroke="var(--gray-200)" stroke-width="22"/>
                    @foreach($segs as $seg)
                        @php $len = $seg['pct']/100 * $circ; @endphp
                        <circle cx="70" cy="70" r="58" fill="none"
                            stroke="{{ $seg['col'] }}" stroke-width="22"
                            stroke-dasharray="{{ $len }} {{ $circ }}"
                            stroke-dashoffset="{{ -$offset }}"
                            transform="rotate(-90 70 70)"/>
                        @php $offset += $len; @endphp
                    @endforeach
                    <text x="70" y="66" text-anchor="middle" font-size="20" font-weight="700" fill="var(--navy)">{{ $pPr }}%</text>
                    <text x="70" y="82" text-anchor="middle" font-size="10" fill="var(--gray-400)">présents</text>
                </svg>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;font-size:13px">
                        <span style="width:10px;height:10px;border-radius:50%;background:#2e7d52;display:inline-block"></span>
                        Présents : {{ $present }} ({{ $pPr }}%)
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;font-size:13px">
                        <span style="width:10px;height:10px;border-radius:50%;background:#b83232;display:inline-block"></span>
                        Absents : {{ $absent }} ({{ $pAb }}%)
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px">
                        <span style="width:10px;height:10px;border-radius:50%;background:#c06020;display:inline-block"></span>
                        Justifiés : {{ $justifie }} ({{ $pJu }}%)
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- LIENS RAPIDES -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
    <a href="{{ route('classes.index') }}" class="card" style="text-decoration:none;padding:18px 20px;display:flex;align-items:center;gap:12px">
        <div style="width:40px;height:40px;border-radius:10px;background:#e8f0ff;display:flex;align-items:center;justify-content:center">
            <svg viewBox="0 0 24 24" fill="#2952b3" width="20" height="20"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
        </div>
        <div>
            <div style="font-weight:600;font-size:14px;color:var(--navy)">Classes</div>
            <div style="font-size:12px;color:var(--gray-400)">{{ $totalClasses }} classe(s)</div>
        </div>
    </a>
    <a href="{{ route('matieres.index') }}" class="card" style="text-decoration:none;padding:18px 20px;display:flex;align-items:center;gap:12px">
        <div style="width:40px;height:40px;border-radius:10px;background:#f0e8ff;display:flex;align-items:center;justify-content:center">
            <svg viewBox="0 0 24 24" fill="#6b2db3" width="20" height="20"><path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>
        </div>
        <div>
            <div style="font-weight:600;font-size:14px;color:var(--navy)">Matières</div>
            <div style="font-size:12px;color:var(--gray-400)">{{ $totalMatieres }} matière(s)</div>
        </div>
    </a>
    <a href="{{ route('etudiants.index') }}" class="card" style="text-decoration:none;padding:18px 20px;display:flex;align-items:center;gap:12px">
        <div style="width:40px;height:40px;border-radius:10px;background:var(--green-light);display:flex;align-items:center;justify-content:center">
            <svg viewBox="0 0 24 24" fill="#2e7d52" width="20" height="20"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
        </div>
        <div>
            <div style="font-weight:600;font-size:14px;color:var(--navy)">Étudiants</div>
            <div style="font-size:12px;color:var(--gray-400)">{{ $totalEtudiants }} inscrit(s)</div>
        </div>
    </a>
    <a href="{{ route('enseignants.index') }}" class="card" style="text-decoration:none;padding:18px 20px;display:flex;align-items:center;gap:12px">
        <div style="width:40px;height:40px;border-radius:10px;background:var(--orange-light);display:flex;align-items:center;justify-content:center">
            <svg viewBox="0 0 24 24" fill="#c06020" width="20" height="20"><path d="M20 17a2 2 0 002-2V4a2 2 0 00-2-2H9.46c.35.61.54 1.3.54 2h10v11h-9v2h9zM15 7H4a2 2 0 00-2 2v13l4-4h9a2 2 0 002-2V9a2 2 0 00-2-2z"/></svg>
        </div>
        <div>
            <div style="font-weight:600;font-size:14px;color:var(--navy)">Enseignants</div>
            <div style="font-size:12px;color:var(--gray-400)">{{ $totalEnseignants }} enseignant(s)</div>
        </div>
    </a>
</div>
@endsection