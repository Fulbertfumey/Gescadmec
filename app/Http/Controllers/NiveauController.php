<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Niveau;

class NiveauController extends Controller
{
    public function index() {
        $niveaux = Niveau::all();
        return view('niveaux.index', compact('niveaux'));
    }

    public function create() {
        return view('niveaux.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nom' => 'required|string|max:50',
            'frais_total' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'duree_jours' => 'nullable|integer|min:1'
        ]);

        Niveau::create($data);

        return redirect()->route('niveaux.index')->with('success', 'Niveau créé avec succès.');
    }

    public function edit($id) {
        $niveau = Niveau::findOrFail($id);
        return view('niveaux.edit', compact('niveau'));
    }

    public function update(Request $request, $id) {
        $niveau = Niveau::findOrFail($id);

        $data = $request->validate([
            'nom' => 'required|string|max:50',
            'frais_total' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'duree_jours' => 'nullable|integer|min:1'
        ]);

        $niveau->update($data);

        return redirect()->route('niveaux.index')->with('success', 'Niveau mis à jour.');
    }

    public function destroy($id) {
        $niveau = Niveau::findOrFail($id);
        $niveau->delete();

        return redirect()->route('niveaux.index')->with('success', 'Niveau supprimé.');
    }

    // Voir les étudiants inscrits pour un niveau
    public function etudiants($id) {
        $niveau = Niveau::with('inscriptions.etudiant')->findOrFail($id);
        return view('niveaux.etudiants', compact('niveau'));
    }
}
