@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter une matière</h2>

    <form action="{{ route('matieres.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Classe</label>
            <select name="classe_id" class="form-control" required>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Enseignant</label>
            <select name="enseignant_id" class="form-control" required>
                @foreach($enseignants as $enseignant)
                    <option value="{{ $enseignant->id }}">{{ $enseignant->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection