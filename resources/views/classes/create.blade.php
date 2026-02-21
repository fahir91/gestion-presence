@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter une classe</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('classes.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nom">Nom de la classe</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Créer</button>
    </form>
</div>
@endsection
