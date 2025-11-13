<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de paiement</title>
    <style>
        @media print {
            .btn-print {
                display: none; /* Masque le bouton d’impression */
            }
            body {
                margin: 0;
                padding: 0;
            }
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 40px auto;
            max-width: 700px;
            background-color: #fff;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header img {
            width: 80px;
            height: auto;
        }

        .content {
            border: 1px solid #000;
            padding: 20px 30px;
            border-radius: 10px;
            line-height: 1.6;
        }

        .content p {
            margin: 6px 0;
            font-size: 15px;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .signature {
            text-align: right;
            margin-top: 40px;
        }

        .signature p {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 200px;
            text-align: center;
            margin-left: auto;
        }

        .btn-print {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        {{-- Si tu as un logo --}}
        {{-- <img src="{{ asset('images/logo.png') }}" alt="Logo"> --}}
        <h2>🎓 Académie de Langues</h2>
        <h3><u>Reçu de paiement</u></h3>
    </div>

    <div class="content">
        <p><strong>Numéro du reçu :</strong> {{ $paiement->numero_recu }}</p>
        <p><strong>Étudiant :</strong> {{ $paiement->inscription->etudiant->prenom }} {{ $paiement->inscription->etudiant->nom }}</p>
        <p><strong>Niveau :</strong> {{ $paiement->inscription->niveau->nom }}</p>
        <p><strong>Montant payé :</strong> {{ number_format($paiement->montant,0,',',' ') }} CFA</p>
        <p><strong>Mode de paiement :</strong> {{ $paiement->mode_paiement }}</p>
        <p><strong>Date du paiement :</strong> {{ $paiement->date_paiement->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="footer">
        <p><strong>Fait à :</strong> [Ville] — <strong>Le :</strong> {{ now()->format('d/m/Y') }}</p>

        <div class="signature">
            <p>Signature / Cachet</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <button onclick="window.print();" class="btn-print">🖨 Imprimer le reçu</button>
    </div>
</body>
</html>
