@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des matières</h2>

    <a href="{{ route('matieres.create') }}" class="btn btn-primary mb-3">
        Ajouter une matière
    </a>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Classe</th>
                <th>Enseignant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matieres as $matiere)
                <tr>
                    <td>{{ $matiere->nom }}</td>
                    <td>{{ $matiere->classe->nom }}</td>
                    <td>{{ $matiere->enseignant->name }}</td>
                    <td>
                        <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-warning btn-sm">
                            Modifier
                        </a>

                        <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
