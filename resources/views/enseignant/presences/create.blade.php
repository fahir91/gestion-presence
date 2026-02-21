@extends('layouts.app')
@section('title', 'Prise de présence — ' . $matiere->nom)

@section('content')
<div class="topbar">
    <div>
        <h2>Prise de présence</h2>
        <p>{{ $matiere->nom }} — {{ $matiere->classe?->nom ?? '—' }} — {{ now()->format('d/m/Y') }}</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('enseignant.presences.index', ['matiere_id' => $matiere->id]) }}" class="btn btn-outline">
            ← Retour
        </a>
    </div>
</div>

@if($etudiants->isEmpty())
    <div class="card">
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
            <p>Aucun étudiant dans cette classe.</p>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $etudiants->count() }} étudiant(s)</div>
                <div class="card-subtitle">Marquez le statut de chaque étudiant</div>
            </div>
            <div style="display:flex;gap:8px">
                <button type="button" class="btn btn-sm btn-outline" onclick="setAll('present')">✓ Tous présents</button>
                <button type="button" class="btn btn-sm btn-outline" onclick="setAll('absent')">✗ Tous absents</button>
            </div>
        </div>

        <form method="POST" action="{{ route('enseignant.presences.store') }}">
            @csrf
            <input type="hidden" name="matiere_id" value="{{ $matiere->id }}">
            <input type="hidden" name="classe_id"  value="{{ $matiere->classe_id }}">

            <table>
                <thead>
                    <tr>
                        <th style="width:60%">Étudiant</th>
                        <th>Statut de présence</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etu)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar-sm" style="background:var(--gray-100);color:var(--gray-600)">
                                        {{ strtoupper(substr($etu->name,0,2)) }}
                                    </div>
                                    {{ $etu->name }}
                                </div>
                            </td>
                            <td>
                                {{-- Champ hidden qui sera mis à jour par JS --}}
                                <input type="hidden" name="statuses[{{ $etu->id }}]" id="statut-{{ $etu->id }}" value="present">
                                <div class="pres-toggle" id="pres-{{ $etu->id }}">
                                    <button type="button" class="pres-btn sel-present"
                                            onclick="setPres('{{ $etu->id }}','present',this)">
                                        Présent
                                    </button>
                                    <button type="button" class="pres-btn"
                                            onclick="setPres('{{ $etu->id }}','absent',this)">
                                        Absent
                                    </button>
                                    <button type="button" class="pres-btn"
                                            onclick="setPres('{{ $etu->id }}','justifie',this)">
                                        Justifié
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding:16px 22px;border-top:1px solid var(--gray-200);display:flex;gap:10px;justify-content:flex-end">
                <a href="{{ route('enseignant.presences.index', ['matiere_id' => $matiere->id]) }}" class="btn btn-outline">
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    Enregistrer les présences
                </button>
            </div>
        </form>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function setAll(statut) {
        document.querySelectorAll('[id^="pres-"]').forEach(function(container) {
            const uid = container.id.replace('pres-', '');
            const idx = statut === 'present' ? 0 : statut === 'absent' ? 1 : 2;
            const btn = container.querySelectorAll('.pres-btn')[idx];
            if (btn) setPres(uid, statut, btn);
        });
    }
</script>
@endpush