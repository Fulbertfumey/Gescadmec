<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;
use App\Models\Etudiant;
use App\Models\Niveau;
use Carbon\Carbon;

class InscriptionController extends Controller
{
    // Liste
    public function index()
    {
        $inscriptions = Inscription::with(['etudiant', 'niveau'])->get();
        return view('inscriptions.index', compact('inscriptions'));
    }

    // Formulaire d’ajout
    public function create(Request $request)
    {
        $etudiants = Etudiant::all();
        $niveaux = Niveau::all();
        $selectedEtudiant = $request->get('etudiant');
        return view('inscriptions.create', compact('etudiants', 'niveaux', 'selectedEtudiant'));
    }

    // Enregistrement
    public function store(Request $request)
    {
        $data = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'montant_total' => 'required|numeric|min:1',
            'montant_paye' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        Inscription::create($data);

        return redirect()->route('inscriptions.index')->with('success', 'Inscription enregistrée avec succès.');
    }

    // Détail
    public function show($id)
    {
        $inscription = Inscription::with(['etudiant', 'niveau', 'paiements'])->findOrFail($id);
        return view('inscriptions.show', compact('inscription'));
    }

    // Formulaire d’édition
    public function edit($id)
    {
        $inscription = Inscription::findOrFail($id);
        $etudiants = Etudiant::all();
        $niveaux = Niveau::all();
        return view('inscriptions.edit', compact('inscription', 'etudiants', 'niveaux'));
    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        $data = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'montant_total' => 'required|numeric|min:1',
            'montant_paye' => 'required|numeric|min:0',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut'
        ]);

        $inscription->update($data);

        return redirect()->route('inscriptions.index')->with('success', 'Inscription mise à jour.');
    }

    // Suppression
    public function destroy($id)
    {
        $inscription = Inscription::findOrFail($id);
        $inscription->delete();
        return redirect()->route('inscriptions.index')->with('success', 'Inscription supprimée.');
    }
}
