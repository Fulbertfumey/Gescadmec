@extends('layouts.app')

@section('content')
<div class="container">
    <h2>📋 Liste des inscriptions</h2>

    {{-- Bouton d’ajout --}}
    <div style="margin-bottom: 15px;">
        <a href="{{ route('inscriptions.create') }}" class="btn btn-primary">➕ Nouvelle inscription</a>
    </div>

    {{-- Tableau des inscriptions --}}
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Étudiant</th>
                <th>Niveau</th>
                <th>Montant total</th>
                <th>Montant payé</th>
                <th>Reste à payer</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Jours restants</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($inscriptions as $ins)
            <tr>
                <td>{{ $ins->etudiant->prenom }} {{ $ins->etudiant->nom }}</td>
                <td>{{ $ins->niveau->nom }}</td>
                <td>{{ number_format($ins->montant_total,0,',',' ') }} CFA</td>
                <td>{{ number_format($ins->montant_paye,0,',',' ') }} CFA</td>
                <td>{{ number_format($ins->reste,0,',',' ') }} CFA</td>
                <td>{{ \Carbon\Carbon::parse($ins->date_debut)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($ins->date_fin)->format('d/m/Y') }}</td>
                <td>{{ $ins->joursRestants }} jours</td>
                <td>{{ $ins->statut() }}</td>
                <td>
                    {{-- Voir détail --}}
                    <a href="{{ route('inscriptions.show',$ins->id) }}" title="Voir">👁</a> |

                    {{-- Modifier --}}
                    <a href="{{ route('inscriptions.edit',$ins->id) }}" title="Modifier">✏</a> |

                    {{-- Supprimer --}}
                    <form action="{{ route('inscriptions.destroy',$ins->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Supprimer" onclick="return confirm('Supprimer cette inscription ?')" style="border:none; background:none; cursor:pointer;">🗑</button>
                    </form> |

                    {{-- Paiement --}}
                    <a href="{{ url('/paiements/create?inscription='.$ins->id) }}" title="Ajouter un paiement">💰</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align:center;">Aucune inscription enregistrée.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
