<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;

class EtudiantController extends Controller
{
    // 1) Liste des étudiants
    public function index()
    {
        // récupère tous les étudiants ordonnés par nom
        $etudiants = Etudiant::orderBy('nom')->get();
        return view('etudiants.index', compact('etudiants'));
    }

    // 2) formulaire création
    public function create()
    {
        return view('etudiants.create');
    }

    // 3) enregistrement
    public function store(Request $request)
    {
        // validation serveur
        $data = $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:etudiants,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        Etudiant::create($data);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant créé.');
    }

    // 4) afficher le détail d'un étudiant (avec ses inscriptions)
    public function show($id)
    {
        $etudiant = Etudiant::with('inscriptions.niveau')->findOrFail($id);
        return view('etudiants.show', compact('etudiant'));
    }

    // 5) formulaire édition
    public function edit($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        return view('etudiants.edit', compact('etudiant'));
    }

    // 6) mise à jour
    public function update(Request $request, $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $data = $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:etudiants,email,'.$etudiant->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
        ]);

        $etudiant->update($data);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour.');
    }

    // 7) suppression
    public function destroy($id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $etudiant->delete();
        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé.');
    }
}
