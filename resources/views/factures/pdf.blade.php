<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $facture->numero }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        h1, h3 { text-align: center; }
        .header { display: flex; align-items: flex-start; margin-bottom: 20px; }
        .header img { width: 100px; margin-right: 15px; }
        .header-text { font-size: 14px; }
        /* Signature comme sur le bordereau */
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature p {
            margin-bottom: 0;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- En-tête avec logo -->
    <div class="header">
        <img src="{{ public_path('images/nasute_logo.jpg') }}" alt="Logo">
        <div class="header-text">
            <h1>Facture N° {{ $facture->numero }}</h1>
            <p><strong>Date :</strong> {{ $facture->date_facture->format('d/m/Y') }}</p>
            <p><strong>Client :</strong> {{ $facture->client }}</p>
        </div>
    </div>

    <h3>Détails des produits</h3>
    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Prix Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($facture->produits as $produit)
                <tr>
                    <td>{{ $produit->pivot->designation }}</td>
                    <td>{{ $produit->pivot->quantite }}</td>
                    <td>{{ number_format($produit->pivot->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($produit->pivot->prix_total, 2, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Résumé</h3>
    <table>
        <tr>
            <th>Montant HT</th>
            <td>{{ number_format($montant_ht, 2, ',', ' ') }} FCFA</td>
        </tr>
        <tr>
            <th>TVA (18%)</th>
            <td>{{ number_format($tva, 2, ',', ' ') }} FCFA</td>
        </tr>
        <tr>
            <th>Total TTC</th>
            <td><strong>{{ number_format($total_ttc, 2, ',', ' ') }} FCFA</strong></td>
        </tr>
    </table>

    <!-- Signature comme sur le bordereau -->
    <div class="signature">
        <p>Signature</p>
        <div class="signature-line"></div>
    </div>
</body>
</html>
