<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model {
    protected $fillable = ['inscription_id','montant','mode_paiement','numero_recu','date_paiement'];
    public function inscription(){ return $this->belongsTo(Inscription::class); }

    protected $casts = [
    'date_paiement' => 'datetime',
];
}
