@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de la classe</h1>
    <p><strong>ID :</strong> {{ $classe->id }}</p>
    <p><strong>Nom :</strong> {{ $classe->nom }}</p>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
