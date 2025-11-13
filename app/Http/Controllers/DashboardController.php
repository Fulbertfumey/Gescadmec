<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Etudiant;
// use App\Models\Inscription;
// use App\Models\Besoin;
// use App\Models\Paiement;

// class DashboardController extends Controller
// {
//     public function index()
//     {
//         // Récupérer les statistiques globales
//         $totalEtudiants = Etudiant::count();
//         $totalInscriptions = Inscription::count();
//         $totalPaiements = Paiement::sum('montant');

//         // Récupérer toutes les inscriptions avec les relations étudiant et niveau
//         $inscriptions = Inscription::with(['etudiant', 'niveau'])->get();

//         // Retourner toutes les variables à la vue
//         return view('dashboard', compact(
//             'inscriptions',
//             'totalEtudiants',
//             'totalInscriptions',
//             'totalPaiements'
//         ));
//     }
// }

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Niveau;
class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $totalEtudiants = Etudiant::count();
        $totalInscriptions = Inscription::count();
        $totalPaiements = Paiement::sum('montant');

        // Dernières inscriptions (5 plus récentes)
        $dernieresInscriptions = Inscription::with(['etudiant', 'niveau'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Statistiques par niveau
        $statsNiveaux = Niveau::withCount('inscriptions')->get();

        return view('dashboard', compact(
            'totalEtudiants',
            'totalInscriptions',
            'totalPaiements',
            'dernieresInscriptions',
            'statsNiveaux'
        ));
    }
}