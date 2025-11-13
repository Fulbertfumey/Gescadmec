<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Carbon\Carbon;

class Inscription extends Model {
        protected $fillable = ['etudiant_id','niveau_id','date_debut','date_fin','montant_total','montant_paye'];

        protected $dates = ['date_debut','date_fin'];

    public function etudiant(){ return $this->belongsTo(Etudiant::class); }
    public function niveau(){ return $this->belongsTo(Niveau::class); }
    public function paiements(){ return $this->hasMany(Paiement::class); }

    public function getJoursRestantsAttribute(){
        $today = Carbon::now();
        $end = Carbon::parse($this->date_fin);
        return $today->gt($end)?0:$today->diffInDays($end);
    }

    // montant payé calculé depuis la colonne mountant_paye ou sommaire des paiements
    public function getMontantPayeAttribute()
    {
        // si tu utilises une colonne montant_paye :
        if ($this->attributes['montant_paye'] ?? null) {
            return (float)$this->attributes['montant_paye'];
        }
        // sinon, calcul depuis paiements
        return (float) $this->paiements()->sum('montant');
    }

    
    public function getResteAttribute(){ return $this->montant_total - $this->montant_paye; }

      public function statut()
    {
        return $this->joursRestants > 0 ? 'En cours' : 'Terminée';
    }
}
