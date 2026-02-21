@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des classes</h1>
    <a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">Ajouter une classe</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classes as $classe)
            <tr>
                <td>{{ $classe->id }}</td>
                <td>{{ $classe->nom }}</td>
                <td>
                    <div style="display:flex;gap:6px">
                        <a href="{{ route('classes.edit', $classe->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ url('admin/classes/' . $classe->id) }}" method="POST" style="margin:0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette classe ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection