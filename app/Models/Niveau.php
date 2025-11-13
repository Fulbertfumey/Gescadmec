<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use HasFactory;

    protected $fillable = ['nom','frais_total'];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    // Fonction pour obtenir tous les étudiants inscrits
    public function etudiants()
    {
        return $this->hasManyThrough(
            Etudiant::class,
            Inscription::class,
            'niveau_id', // clé étrangère sur Inscription
            'id',        // clé primaire sur Etudiant
            'id',        // clé primaire sur Niveau
            'etudiant_id' // clé étrangère sur Inscription vers Etudiant
        );
    }
}
