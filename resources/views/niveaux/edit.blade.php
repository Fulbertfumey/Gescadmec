@extends('layouts.app')

@section('content')
<h2>Modifier Niveau</h2>

<form method="POST" action="{{ route('niveaux.update', $niveau->id) }}">
@csrf
@method('PUT')

<label>Nom :</label>
<input type="text" name="nom" value="{{ $niveau->nom }}" required><br>

<label>Description :</label>
<input type="text" name="description" value="{{ $niveau->description }}"><br>

<label>Frais Total :</label>
<input type="number" name="frais_total" value="{{ $niveau->frais_total }}" required step="0.01"><br>

<label>Durée (jours) :</label>
<input type="number" name="duree_jours" value="{{ $niveau->duree_jours }}"><br>

<button type="submit">Mettre à jour</button>
<a href="{{ route('niveaux.index') }}">Annuler</a>
</form>
@endsection
