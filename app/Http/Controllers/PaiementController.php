<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Inscription;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaiementController extends Controller
{
    // Liste des paiements
    public function index()
    {
        $paiements = Paiement::with('inscription.etudiant','inscription.niveau')->get();
        return view('paiements.index', compact('paiements'));
    }

    // Formulaire d’ajout
    public function create(Request $request)
    {
        $inscriptions = Inscription::with('etudiant','niveau')->get();
        $selected = $request->get('inscription'); // permet de pré-sélectionner une inscription
        return view('paiements.create', compact('inscriptions', 'selected'));
    }

    // Enregistrement d’un paiement
    public function store(Request $request)
    {
        $data = $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant' => 'required|numeric|min:1',
            'mode_paiement' => 'nullable|string|max:50',
            'date_paiement' => 'required|date'
        ]);

        $inscription = Inscription::findOrFail($data['inscription_id']);
        $reste = $inscription->reste;

        // Vérifie si le paiement dépasse le montant dû
        if ($data['montant'] > $reste) {
            return back()->withErrors(['montant' => 'Le montant dépasse le solde restant (' . $reste . ' CFA).'])->withInput();
        }

        // Création du paiement
        $paiement = Paiement::create([
            'inscription_id' => $data['inscription_id'],
            'montant' => $data['montant'],
            'mode_paiement' => $data['mode_paiement'] ?? 'Espèces',
            'date_paiement' => Carbon::now(),
            'numero_recu' => 'RCPT-' . strtoupper(Str::random(6)),
        ]);

        // Mise à jour du montant payé de l’inscription (si colonne `montant_paye` existe)
        if (isset($inscription->montant_paye)) {
            $inscription->increment('montant_paye', $data['montant']);
        }

        return redirect()->route('inscriptions.show', $inscription->id)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    // Édition d’un paiement
    public function edit($id)
    {
        $paiement = Paiement::findOrFail($id);
        $inscriptions = Inscription::with('etudiant')->get();
        return view('paiements.edit', compact('paiement', 'inscriptions'));
    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $paiement = Paiement::findOrFail($id);

        $data = $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant' => 'required|numeric|min:1',
            'mode_paiement' => 'nullable|string|max:50',
        ]);

        $paiement->update($data);

        return redirect()->route('paiements.index')->with('success', 'Paiement mis à jour.');
    }

    // Suppression
    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->delete();

        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé.');
    }

    public function showRecu($id)
{
    $paiement = Paiement::with('inscription.etudiant','inscription.niveau')->findOrFail($id);
    return view('recus.show', compact('paiement'));
}

}
