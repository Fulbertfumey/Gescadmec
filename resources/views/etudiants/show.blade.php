@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails de l'étudiant</h2>

    <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
    <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
    <p><strong>Email :</strong> {{ $etudiant->email }}</p>
    <p><strong>Téléphone :</strong> {{ $etudiant->telephone }}</p>
    <p><strong>Adresse :</strong> {{ $etudiant->adresse }}</p>

    <h3>Inscriptions de cet étudiant :</h3>
    <ul>
        @forelse($etudiant->inscriptions as $ins)
            <li>{{ $ins->niveau->nom }} — payé : {{ $ins->montant_paye }} CFA, reste : {{ $ins->reste() }} CFA</li>
        @empty
            <li>Aucune inscription enregistrée.</li>
        @endforelse
    </ul>

    <a href="{{ url('/inscriptions/create?etudiant='.$etudiant->id) }}">⚙ Ajouter une inscription</a>
</div>
@endsection
