@extends('layouts.app')
@section('title', 'Étudiants')

@section('content')
<div class="topbar">
    <div>
        <h2>Étudiants</h2>
        <p>{{ $etudiants->count() }} étudiant(s) enregistré(s)</p>
    </div>
    <div class="topbar-actions">
        <input class="search-input" placeholder="Rechercher..." oninput="filterTable(this,'tbl-etudiants')">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z"/></svg>
            Ajouter
        </a>
    </div>
</div>

<div class="card">
    <table id="tbl-etudiants">
        <thead>
            <tr>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Absences</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($etudiants as $u)
                @php
                    $absences  = $u->presences->where('statut','absent')->count();
                    $justifies = $u->presences->where('statut','justifie')->count();
                @endphp
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="avatar-sm" style="background:var(--gray-100);color:var(--gray-600)">
                                {{ strtoupper(substr($u->name,0,2)) }}
                            </div>
                            {{ $u->name }}
                        </div>
                    </td>
                    <td style="color:var(--gray-600)">{{ $u->email }}</td>
                    <td>{{ $u->classe?->nom ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center">
                            @if($absences > 0)
                                <span class="badge badge-absent">{{ $absences }} absent(s)</span>
                            @endif
                            @if($justifies > 0)
                                <span class="badge badge-justified">{{ $justifies }} justifié(s)</span>
                            @endif
                            @if($absences === 0 && $justifies === 0)
                                <span class="badge badge-present">Aucune absence</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <form method="POST" action="{{ url('admin/users/' . $u->id) }}"
                              onsubmit="return confirm('Supprimer cet étudiant ?')" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:32px;color:var(--gray-400)">
                        Aucun étudiant enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection