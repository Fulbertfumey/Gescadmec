@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter un Besoin</h2>

    <form method="POST" action="{{ route('besoins.store') }}">
        @csrf

        <label>Étudiant :</label>
        <select name="etudiant_id" required>
            <option value="">-- Sélectionner --</option>
            @foreach($etudiants as $e)
                <option value="{{ $e->id }}">{{ $e->prenom }} {{ $e->nom }}</option>
            @endforeach
        </select><br>

        <label>Titre :</label>
        <input type="text" name="titre" required><br>

        <label>Description :</label>
        <textarea name="description" rows="4" required></textarea><br>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('besoins.index') }}">Annuler</a>
    </form>
</div>
@endsection
