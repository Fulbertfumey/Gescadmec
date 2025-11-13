@extends('layouts.app')

@section('content')
<style>

    .form-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.form-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #007bff;
    font-size: 1.6rem;
    font-weight: 600;
}

.styled-form .form-group {
    margin-bottom: 18px;
}

.styled-form label {
    display: block;
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}

.styled-form input,
.styled-form select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.2s ease-in-out;
}

.styled-form input:focus,
.styled-form select:focus {
    border-color: #007bff;
    box-shadow: 0 0 4px rgba(0,123,255,0.3);
    outline: none;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 25px;
}

.btn-primary {
    background: #007bff;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #f3f3f3;
    color: #333;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: #e2e2e2;
}

</style>
<div class="form-container">
    <h2>📝 Nouvelle Inscription</h2>

    <form method="POST" action="{{ route('inscriptions.store') }}" class="styled-form">
        @csrf

        <div class="form-group">
            <label for="etudiant_id">Étudiant :</label>
            <select name="etudiant_id" id="etudiant_id" required>
                <option value="">-- Sélectionner --</option>
                @foreach($etudiants as $e)
                    <option value="{{ $e->id }}" {{ (isset($selectedEtudiant) && $selectedEtudiant == $e->id) ? 'selected' : '' }}>
                        {{ $e->prenom }} {{ $e->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="niveau_id">Niveau :</label>
            <select name="niveau_id" id="niveau_id" required>
                <option value="">-- Sélectionner un niveau --</option>
                @foreach($niveaux as $n)
                    <option value="{{ $n->id }}">{{ $n->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="montant_total">Montant total :</label>
            <input type="number" name="montant_total" id="montant_total" required placeholder="Ex : 150000">
        </div>

        <div class="form-group">
            <label for="montant_paye">Montant payé :</label>
            <input type="number" name="montant_paye" id="montant_paye" required placeholder="Ex : 50000">
        </div>

        <div class="form-group">
            <label for="date_debut">Date début :</label>
            <input type="date" name="date_debut" id="date_debut" required>
        </div>

        <div class="form-group">
            <label for="date_fin">Date fin :</label>
            <input type="date" name="date_fin" id="date_fin" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">💾 Enregistrer</button>
            <a href="{{ route('inscriptions.index') }}" class="btn-secondary">← Retour</a>
        </div>
    </form>
    
</div>

@endsection


