@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter un Paiement</h2>

    <form method="POST" action="{{ route('paiements.store') }}">
        @csrf

        <label for="inscription">Inscription :</label>
        <select name="inscription_id" required>
            <option value="">-- Sélectionner une inscription --</option>
            @foreach($inscriptions as $i)
                <option value="{{ $i->id }}" {{ (isset($selected) && $selected == $i->id) ? 'selected' : '' }}>
                    {{ $i->etudiant->prenom }} {{ $i->etudiant->nom }} ({{ $i->niveau->nom }})
                </option>
            @endforeach
        </select>
        <br>

        <label>Montant :</label>
        <input type="number" name="montant" min="1" step="1000000" required><br>

        <label>Mode de paiement :</label>
        <select name="mode_paiement">
            <option value="Espèces">Espèces</option>
            <option value="Virement">Virement</option>
            <option value="Chèque">Chèque</option>
        </select><br>

        <label>Date du paiement :</label>
        <input type="date" name="date_paiement" value="{{ date('Y-m-d') }}" required><br>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('paiements.index') }}">Annuler</a>
    </form>
</div>
@endsection
