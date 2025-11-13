{{-- @extends('layouts.app')
@section('content')
<div class="container dashboard">
<h2>Bonjour, Secrétaire !</h2>
<div class="cards">
<div class="card"><h3>Étudiants</h3><p>{{ $totalEtudiants }}</p></div>
<div class="card"><h3>Inscriptions</h3><p>{{ $totalInscriptions }}</p></div>
<div class="card"><h3>Montant total payé</h3><p>{{ number_format($totalPaiements,2,',',' ') }} CFA</p></div>
</div>
</div>

    <h4>Étudiants inscrits</h4>
<table class="table table-bordered">
<thead class="table-light"><tr>
<th>Nom</th><th>Prénom</th><th>Niveau</th><th>Montant payé</th><th>Reste</th><th>Jours restants</th><th>Actions</th>
</tr></thead>
<tbody>
@foreach($inscriptions as $inscription)
<tr>
<td>{{ $inscription->etudiant->nom }}</td>
<td>{{ $inscription->etudiant->prenom }}</td>
<td>{{ $inscription->niveau->nom }}</td>
<td>{{ $inscription->montant_paye }}</td>
<td>{{ $inscription->reste }}</td> <!-- ✅ correct -->
<td>{{ $inscription->jours_restants }}</td> <!-- ✅ correct -->
<td>
<a href="{{ route('recus.show',$inscription->id) }}" class="btn btn-info btn-sm me-1">Voir / Imprimer Reçu</a>
<a href="{{ route('paiements.create') }}" class="btn btn-warning btn-sm">Ajouter Paiement</a>
</td>
</tr>
@endforeach
</tbody>
</table>
@endsection --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Secrétaire</h2>

    <!-- Cartes statistiques -->
    <div class="cards">
        <div class="card">
            <h3>Étudiants</h3>
            <p>{{ $totalEtudiants }}</p>
            <a href="{{ route('etudiants.index') }}">Voir tous</a>
        </div>

        <div class="card">
            <h3>Inscriptions</h3>
            <p>{{ $totalInscriptions }}</p>
            <a href="{{ route('inscriptions.index') }}">Voir toutes</a>
        </div>

        <div class="card">
            <h3>Montant total payé</h3>
            <p>{{ number_format($totalPaiements,2,',',' ') }} CFA</p>
            <a href="{{ route('paiements.index') }}">Voir paiements</a>
        </div>
    </div>

        <!-- Statistiques par niveau -->
<h4 class="section-title">📊 Inscriptions par niveau</h4>

<ul class="niveau-stats">
    @foreach($statsNiveaux as $niveau)
        <li class="niveau-item">
            <span class="niveau-nom">{{ $niveau->nom }}</span>
            <span class="niveau-count">{{ $niveau->inscriptions_count }} inscription(s)</span>
        </li>
    @endforeach
</ul>

    <!-- Dernières inscriptions -->
    <h4>Dernières inscriptions</h4>
    @if($dernieresInscriptions->isEmpty())
        <p>Aucune inscription récente.</p>
    @else
        <table class="table" border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Niveau</th>
                    <th>Payé</th>
                    <th>Reste</th>
                    <th>Jours restants</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dernieresInscriptions as $ins)
                <tr>
                    <td>{{ $ins->etudiant->prenom }} {{ $ins->etudiant->nom }}</td>
                    <td>{{ $ins->niveau->nom }}</td>
                    <td>{{ number_format($ins->montant_paye,0,',',' ') }} CFA</td>
                    <td>{{ number_format($ins->reste,0,',',' ') }} CFA</td>
                    <td>{{ $ins->jours_restants }}</td>
                    <td>{{ $ins->statut() }}</td>
                    <td>
                        <a href="{{ route('inscriptions.show', $ins->id) }}">Voir</a> |
                        <a href="{{ route('paiements.create', ['inscription' => $ins->id]) }}">Paiement</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif


</div>

@endsection

