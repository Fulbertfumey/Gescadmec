@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des Paiements</h2>

    <a href="{{ route('paiements.create') }}" class="btn">➕ Nouveau Paiement</a>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <table class="table" border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>N° Reçu</th>
                <th>Étudiant</th>
                <th>Niveau</th>
                <th>Montant (CFA)</th>
                <th>Mode</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($paiements as $p)
            <tr>
                <td>{{ $p->numero_recu }}</td>
                <td>{{ $p->inscription->etudiant->prenom }} {{ $p->inscription->etudiant->nom }}</td>
                <td>{{ $p->inscription->niveau->nom }}</td>
                <td>{{ number_format($p->montant, 0, ',', ' ') }}</td>
                <td>{{ $p->mode_paiement }}</td>
                <td>{{ $p->date_paiement->format('d/m/Y H:i') }}</td>
                <td>
                    <!-- Lien pour voir / imprimer le reçu -->
                    <a href="{{ route('recus.show', $p->id) }}" target="_blank">🧾 Voir / Imprimer</a>
                    |
                    <!-- Formulaire pour supprimer le paiement -->
                    <form action="{{ route('paiements.destroy', $p->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ce paiement ?')">🗑</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Aucun paiement trouvé.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
