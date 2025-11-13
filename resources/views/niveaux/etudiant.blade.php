@extends('layouts.app')

@section('content')
<h2>Étudiants inscrits au niveau : {{ $niveau->nom }}</h2>

<table border="1" cellpadding="6" cellspacing="0">
<thead>
<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Email</th>
    <th>Téléphone</th>
</tr>
</thead>
<tbody>
@forelse($niveau->inscriptions as $ins)
<tr>
    <td>{{ $ins->etudiant->nom }}</td>
    <td>{{ $ins->etudiant->prenom }}</td>
    <td>{{ $ins->etudiant->email }}</td>
    <td>{{ $ins->etudiant->telephone }}</td>
</tr>
@empty
<tr><td colspan="4">Aucun étudiant inscrit.</td></tr>
@endforelse
</tbody>
</table>

<a href="{{ route('niveaux.index') }}">← Retour</a>
@endsection
