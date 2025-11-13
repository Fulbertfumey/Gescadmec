<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Besoin;
use App\Models\Etudiant;

class BesoinController extends Controller
{
    public function index(Request $request) {
        $besoins = Besoin::all();

        // Cela permet à la secrétaire de voir uniquement les besoins d’un étudiant précis.
         $query = Besoin::with('etudiant');
       if($request->etudiant_id){
        $query->where('etudiant_id', $request->etudiant_id);
    }
    $besoins = $query->get();
        return view('besoins.index', compact('besoins'));
    }

    public function create() {
        $etudiants = Etudiant::all();
        return view('besoins.create', compact('etudiants'));
    }

    public function store(Request $request) {
        Besoin::create($request->all());
        return redirect('/besoins');
    }

    public function edit($id) {
        $besoin = Besoin::findOrFail($id);
        $etudiants = Etudiant::all();
        return view('besoins.edit', compact('besoin','etudiants'));
    }

    public function update(Request $request, $id) {
        $besoin = Besoin::findOrFail($id);
        $besoin->update($request->all());
        return redirect('/besoins');
    }

    public function destroy($id) {
        $besoin = Besoin::findOrFail($id);
        $besoin->delete();
        return redirect('/besoins');
    }
}
