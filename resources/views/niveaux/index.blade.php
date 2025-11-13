@extends('layouts.app')

@section('content')
<h2>Liste des Niveaux</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('niveaux.create') }}">➕ Ajouter un Niveau</a>

<table border="1" cellpadding="6" cellspacing="0" style="margin-top:10px;">
<thead>
<tr>
    <th>Nom</th>
    <th>Description</th>
    <th>Frais Total</th>
    <th>Durée (jours)</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
@forelse($niveaux as $n)
<tr>
    <td>{{ $n->nom }}</td>
    <td>{{ $n->description ?? '—' }}</td>
    <td>{{ number_format($n->frais_total,0,',',' ') }} CFA</td>
    <td>{{ $n->duree_jours ?? '—' }}</td>
    <td>
        <a href="{{ route('niveaux.edit',$n->id) }}">✏ Modifier</a> |
        <form action="{{ route('niveaux.destroy',$n->id) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" onclick="return confirm('Supprimer ce niveau ?')">🗑</button>
        </form> |
        <a href="{{ url('niveaux/'.$n->id.'/etudiants') }}">👀 Étudiants</a>
    </td>
</tr>
@empty
<tr><td colspan="5">Aucun niveau enregistré.</td></tr>
@endforelse
</tbody>
</table>
@endsection
