<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Secretaire;
use Illuminate\Support\Facades\Hash;

class SecretaireSeeder extends Seeder
{
    public function run()
    {
        // Créer un secrétaire par défaut
        Secretaire::create([
            'nom' => 'Dupont',
            'email' => 'secretaire@academie.com',
            'mot_de_passe' => Hash::make('motdepasse123'), // hash ici // Pour un projet réel, hasher le mot de passe
        ]);

        // Exemple : ajouter un deuxième secrétaire
        // Secretaire::create([
        //     'nom' => 'Martin',
        //     'email' => 'martin@academie.com',
        //     'mot_de_passe' => 'password',
        // ]);
    }
}
