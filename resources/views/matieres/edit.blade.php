@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier la matière</h2>

    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control"
                   value="{{ $matiere->nom }}" required>
        </div>

        <div class="mb-3">
            <label>Classe</label>
            <select name="classe_id" class="form-control" required>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}"
                        {{ $matiere->classe_id == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Enseignant</label>
            <select name="user_id" class="form-control" required>
                @foreach($enseignants as $enseignant)
                    <option value="{{ $enseignant->id }}"
                        {{ $matiere->user_id == $enseignant->id ? 'selected' : '' }}>
                        {{ $enseignant->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Mettre à jour
        </button>
    </form>
</div>
@endsection
