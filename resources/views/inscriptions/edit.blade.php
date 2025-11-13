@extends('layouts.app')

@section('content')
<div class="container">
    <h2>✏️ Modifier l’Inscription</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('inscriptions.update', $inscription->id) }}" method="POST" class="form-box">
        @csrf
        @method('PUT')

        <!-- Étudiant -->
        <label for="etudiant_id">Étudiant :</label>
        <select name="etudiant_id" id="etudiant_id" required>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}" 
                    {{ $inscription->etudiant_id == $etudiant->id ? 'selected' : '' }}>
                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                </option>
            @endforeach
        </select>

        <!-- Niveau -->
        <label for="niveau_id">Niveau de langue :</label>
        <select name="niveau_id" id="niveau_id" required>
            @foreach($niveaux as $niveau)
                <option value="{{ $niveau->id }}" 
                    {{ $inscription->niveau_id == $niveau->id ? 'selected' : '' }}>
                    {{ $niveau->nom }}
                </option>
            @endforeach
        </select>

        <!-- Montants -->
        <label for="montant_total">Montant total (CFA) :</label>
        <input type="number" name="montant_total" id="montant_total" 
               value="{{ $inscription->montant_total }}" step="0.01" required>

        <label for="montant_paye">Montant payé (CFA) :</label>
        <input type="number" name="montant_paye" id="montant_paye" 
               value="{{ $inscription->montant_paye }}" step="0.01" required>

        <!-- Dates -->
        <label for="date_debut">Date de début :</label>
        <input type="date" name="date_debut" id="date_debut" 
               value="{{ $inscription->date_debut }}" required>

        <label for="date_fin">Date de fin :</label>
        <input type="date" name="date_fin" id="date_fin" 
               value="{{ $inscription->date_fin }}" required>

        <!-- Boutons -->
        <div class="form-actions">
            <button type="submit" class="btn">✅ Mettre à jour</button>
            <a href="{{ route('inscriptions.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection
