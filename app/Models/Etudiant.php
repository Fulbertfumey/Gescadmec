<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model {
    protected $fillable = ['prenom','nom','email','telephone','adresse'];
    public function inscriptions(){ return $this->hasMany(Inscription::class); }
    public function besoins(){ return $this->hasMany(Besoin::class); }

      // Calcul du reste à payer
    public function reste() {
        return $this->montant_total - $this->montant_paye;
    }

      // Calcul des jours restants
    public function joursRestants() {
        $fin = Carbon::parse($this->date_fin);
        $auj = Carbon::now();
        return $auj->gte($fin) ? 0 : $auj->diffInDays($fin);
    }
}
