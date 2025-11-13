@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des Besoins</h2>

    <!-- Bouton pour ajouter un nouveau besoin -->
    <a href="{{ route('besoins.create') }}" class="btn">➕ Ajouter un Besoin</a>

    <!-- Message de succès -->
    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <!-- Table des besoins -->
    <table class="table" border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Date d’ajout</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($besoins as $b)
            <tr>
                <td>{{ $b->etudiant->prenom }} {{ $b->etudiant->nom }}</td>
                <td>{{ $b->titre }}</td>
                <td>{{ $b->description }}</td>
                <td>{{ $b->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('besoins.edit', $b->id) }}">✏️ Modifier</a> |
                    <form action="{{ route('besoins.destroy', $b->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ce besoin ?')">🗑</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Aucun besoin enregistré.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
