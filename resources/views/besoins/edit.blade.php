@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le Besoin</h2>

    <form method="GET" action="{{ route('besoins.index') }}">
    <select name="etudiant_id" onchange="this.form.submit()">
        <option value="">-- Tous les étudiants --</option>
        @foreach(App\Models\Etudiant::all() as $e)
            <option value="{{ $e->id }}" {{ request('etudiant_id') == $e->id ? 'selected' : '' }}>
                {{ $e->prenom }} {{ $e->nom }}
            </option>
        @endforeach
    </select>
</form>


    <form method="POST" action="{{ route('besoins.update', $besoin->id) }}">
        @csrf
        @method('PUT')

        <label>Étudiant :</label>
        <select name="etudiant_id" required>
            @foreach($etudiants as $e)
                <option value="{{ $e->id }}" {{ $besoin->etudiant_id == $e->id ? 'selected' : '' }}>
                    {{ $e->prenom }} {{ $e->nom }}
                </option>
            @endforeach
        </select><br>

        <label>Titre :</label>
        <input type="text" name="titre" value="{{ $besoin->titre }}" required><br>

        <label>Description :</label>
        <textarea name="description" rows="4" required>{{ $besoin->description }}</textarea><br>

        <button type="submit">Mettre à jour</button>
        <a href="{{ route('besoins.index') }}">Annuler</a>
    </form>
</div>
@endsection
