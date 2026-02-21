@extends('layouts.app')
@section('title', 'Enseignants')

@section('content')
<div class="topbar">
    <div>
        <h2>Enseignants</h2>
        <p>{{ $enseignants->count() }} enseignant(s) enregistré(s)</p>
    </div>
    <div class="topbar-actions">
        <input class="search-input" placeholder="Rechercher..." oninput="filterTable(this,'tbl-enseignants')">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z"/></svg>
            Ajouter
        </a>
    </div>
</div>

<div class="card">
    <table id="tbl-enseignants">
        <thead>
            <tr>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Matières assignées</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enseignants as $u)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="avatar-sm" style="background:#f0e8ff;color:#6b2db3">
                                {{ strtoupper(substr($u->name,0,2)) }}
                            </div>
                            {{ $u->name }}
                        </div>
                    </td>
                    <td style="color:var(--gray-600)">{{ $u->email }}</td>
                    <td>
                        @php $matieres = \App\Models\Matiere::where('enseignant_id', $u->id)->get(); @endphp
                        @if($matieres->count() > 0)
                            <div style="display:flex;flex-wrap:wrap;gap:4px">
                                @foreach($matieres as $m)
                                    <span style="background:#f0e8ff;color:#6b2db3;padding:2px 8px;border-radius:12px;font-size:11.5px;font-weight:500">
                                        {{ $m->nom }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span style="color:var(--gray-400);font-size:13px">Aucune matière</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ url('admin/users/' . $u->id) }}"
                              onsubmit="return confirm('Supprimer cet enseignant ?')" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:32px;color:var(--gray-400)">
                        Aucun enseignant enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection