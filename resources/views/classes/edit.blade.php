@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la classe</h1>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ url('admin/classes/' . $classe->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nom">Nom de la classe</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $classe->nom) }}" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Mettre à jour</button>
    </form>
</div>
@endsection