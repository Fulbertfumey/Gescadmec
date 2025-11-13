@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Nouvel étudiant</h2>

    <form method="POST" action="{{ route('etudiants.store') }}">
        @csrf
        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <label>Nom :</label>
        <input type="text" name="nom" required>

        <label>Email :</label>
        <input type="email" name="email" required>

        <label>Téléphone :</label>
        <input type="text" name="telephone" required>

        <label>Adresse :</label>
        <input type="text" name="adresse">

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="{{ route('etudiants.index') }}">← Retour</a></p>
</div>
@endsection
