@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des étudiants</h2>

    <a href="{{ route('etudiants.create') }}" class="btn btn-success">+ Ajouter un étudiant</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table class="table table-bordered" style="margin-top:15px;">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($etudiants as $etudiant)
            <tr>
                <td>{{ $etudiant->nom }}</td>
                <td>{{ $etudiant->prenom }}</td>
                <td>{{ $etudiant->email }}</td>
                <td>{{ $etudiant->telephone }}</td>
                <td>{{ $etudiant->adresse }}</td>
                <td>
                    <a href="{{ route('etudiants.show',$etudiant->id) }}">👁 Voir</a> |
                    <a href="{{ route('etudiants.edit',$etudiant->id) }}">✏ Modifier</a> |
                    <form action="{{ route('etudiants.destroy',$etudiant->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer cet étudiant ?')">🗑 Supprimer</button>
                    </form> |
                    <a href="{{ url('/inscriptions/create?etudiant='.$etudiant->id) }}">⚙ Associer une inscription</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Aucun étudiant enregistré.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
