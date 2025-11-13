@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails de l’inscription</h2>

    <p><strong>Étudiant :</strong> {{ $inscription->etudiant->prenom }} {{ $inscription->etudiant->nom }}</p>
    <p><strong>Niveau :</strong> {{ $inscription->niveau->nom }}</p>
    <p><strong>Montant total :</strong> {{ number_format($inscription->montant_total, 0, ',', ' ') }} CFA</p>
    <p><strong>Payé :</strong> {{ number_format($inscription->montant_paye, 0, ',', ' ') }} CFA</p>

    {{-- ⚠️ Ici on retire les parenthèses --}}
    <p><strong>Reste :</strong> {{ number_format($inscription->reste, 0, ',', ' ') }} CFA</p>

    <p><strong>Date début :</strong> {{ $inscription->date_debut }}</p>
    <p><strong>Date fin :</strong> {{ $inscription->date_fin }}</p>

    {{-- Même chose ici, jours_restants est un attribut --}}
    <p><strong>Jours restants :</strong> {{ $inscription->jours_restants }}</p>

    {{-- statut() reste une méthode car ce n’est pas un accessor --}}
    <p><strong>Statut :</strong> {{ $inscription->statut() }}</p>

    <a href="{{ url('/paiements/create?inscription='.$inscription->id) }}">💰 Ajouter un paiement</a>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails de l’inscription</h2>

    <p><strong>Étudiant :</strong> {{ $inscription->etudiant->prenom }} {{ $inscription->etudiant->nom }}</p>
    <p><strong>Niveau :</strong> {{ $inscription->niveau->nom }}</p>
    <p><strong>Montant total :</strong> {{ number_format($inscription->montant_total, 0, ',', ' ') }} CFA</p>
    <p><strong>Payé :</strong> {{ number_format($inscription->montant_paye, 0, ',', ' ') }} CFA</p>

    {{-- ⚠️ Ici on retire les parenthèses --}}
    <p><strong>Reste :</strong> {{ number_format($inscription->reste, 0, ',', ' ') }} CFA</p>

    <p><strong>Date début :</strong> {{ $inscription->date_debut }}</p>
    <p><strong>Date fin :</strong> {{ $inscription->date_fin }}</p>

    {{-- Même chose ici, jours_restants est un attribut --}}
    <p><strong>Jours restants :</strong> {{ $inscription->jours_restants }}</p>

    {{-- statut() reste une méthode car ce n’est pas un accessor --}}
    <p><strong>Statut :</strong> {{ $inscription->statut() }}</p>

    <a href="{{ url('/paiements/create?inscription='.$inscription->id) }}">💰 Ajouter un paiement</a>
</div>
@endsection
