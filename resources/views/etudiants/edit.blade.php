@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier l'étudiant</h2>

    <form method="POST" action="{{ route('etudiants.update',$etudiant->id) }}">
        @csrf
        @method('PUT')

        <label>Prénom :</label>
        <input type="text" name="prenom" value="{{ $etudiant->prenom }}" required>

        <label>Nom :</label>
        <input type="text" name="nom" value="{{ $etudiant->nom }}" required>

        <label>Email :</label>
        <input type="email" name="email" value="{{ $etudiant->email }}" required>

        <label>Téléphone :</label>
        <input type="text" name="telephone" value="{{ $etudiant->telephone }}" required>

        <label>Adresse :</label>
        <input type="text" name="adresse" value="{{ $etudiant->adresse }}">

        <button type="submit">Mettre à jour</button>
    </form>

    <p><a href="{{ route('etudiants.index') }}">← Retour</a></p>
</div>
@endsection
