<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Secretaire;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {

    
    public function connexionForm(){ return view('auth.connexion'); }

    public function connexion(Request $req){
        $s = Secretaire::where('email',$req->email)->first();
        if($s && Hash::check($req->mot_de_passe, $s->mot_de_passe)){
    session(['secretaire_id' => $s->id]);
    return redirect('/dashboard');
}
        return back()->with('error','Identifiants incorrects');
    }

    public function deconnexion(){
        session()->forget('secretaire_id');
        return redirect('/');
    }
    
}

