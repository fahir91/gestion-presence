@extends('layouts.app')
@section('title', 'Ajouter un utilisateur')

@section('content')
<div class="topbar">
    <div>
        <h2>Ajouter un utilisateur</h2>
        <p>Créer un compte étudiant ou enseignant</p>
    </div>
    <div class="topbar-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">← Retour</a>
    </div>
</div>

<div style="max-width:620px">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Nouveau compte</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="form-field">
                    <label>Nom complet <span style="color:var(--red)">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="ex: Fatou Diallo">
                    @error('name') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label>Email <span style="color:var(--red)">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@univ.sn">
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field">
                        <label>Rôle <span style="color:var(--red)">*</span></label>
                        <select name="role" required onchange="toggleClasseField(this.value)">
                            <option value="">— Choisir —</option>
                            <option value="etudiant"   {{ old('role') === 'etudiant'   ? 'selected' : '' }}>Étudiant</option>
                            <option value="enseignant" {{ old('role') === 'enseignant' ? 'selected' : '' }}>Enseignant</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                        </select>
                        @error('role') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Champ classe visible seulement pour étudiant --}}
                <div class="form-field" id="field-classe" style="display:none">
                    <label>Classe</label>
                    <select name="classe_id">
                        <option value="">— Aucune —</option>
                        @foreach(\App\Models\Classe::all() as $classe)
                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label>Mot de passe <span style="color:var(--red)">*</span></label>
                        <input type="password" name="password" required placeholder="Min. 6 caractères">
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-field">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" placeholder="Confirmer">
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:4px">
                    <button type="submit" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Créer l'utilisateur
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleClasseField(role) {
        document.getElementById('field-classe').style.display = role === 'etudiant' ? '' : 'none';
    }
    // Au chargement si old value
    toggleClasseField('{{ old("role","") }}');
</script>
@endpush