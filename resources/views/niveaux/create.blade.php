@extends('layouts.app')

@section('content')
<h2>Ajouter un Nouveau Niveau</h2>

<form method="POST" action="{{ route('niveaux.store') }}">
@csrf

<label>Nom :</label>
<input type="text" name="nom" required><br>

<label>Description :</label>
<input type="text" name="description"><br>

<label>Frais Total :</label>
<input type="number" name="frais_total" required step="0.01"><br>

<label>Durée (jours) :</label>
<input type="number" name="duree_jours"><br>

<button type="submit">Enregistrer</button>
<a href="{{ route('niveaux.index') }}">Annuler</a>
</form>
@endsection
