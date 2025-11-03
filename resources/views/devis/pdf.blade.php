<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Devis {{ $devis->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 0; padding: 0; }
        header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        header img { height: 60px; } /* Ajustez selon la taille du logo */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #8fbbf1ff; }
        .totaux { margin-top: 20px; width: 50%; float: right; }
    </style>
</head>
<body>
    <header>
        <div>
            <img src="{{ public_path('images/nasute_logo.jpg') }}" alt="Logo Entreprise">
        </div>
        <div>
            <!-- <h1>NasutBusinessPlus</h1> -->
            <!-- <p>Guediawaye | 77 777 77 77 | email@nasutbusinessplus.com</p> -->
        </div>
    </header>

    <h2>DEVIS N° {{ $devis->numero }}</h2>
    <p>Date de création : {{ $devis->date_creation }}</p>
    <p>Date d’échéance : {{ $devis->date_echeance }}</p>
    <p><strong>Client :</strong> {{ $devis->client }}</p>

    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Quantité</th>
                <th>Prix U.</th>
                <th>Prix HT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($devis->devisProduits as $item)
            <tr>
                <td>{{ $item->produit->nom ?? 'N/A' }}</td>
                <td style="text-align:center">{{ $item->quantite }}</td>
                <td style="text-align:right">{{ number_format($item->prix_unitaire, 0, ',', ' ') }}</td>
                <td style="text-align:right">{{ number_format($item->prix_total, 0, ',', ' ') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totaux">
        <tr>
            <td><strong>Montant HT</strong></td>
            <td style="text-align:right">{{ number_format($montant_ht, 0, ',', ' ') }}</td>
        </tr>
        <tr>
            <td><strong>Total TVA 18%</strong></td>
            <td style="text-align:right">{{ number_format($tva, 2, ',', ' ') }}</td>
        </tr>
        <tr>
            <td><strong>TOTAL TTC</strong></td>
            <td style="text-align:right">{{ number_format($total_ttc, 0, ',', ' ') }} FCFA</td>
        </tr>
    </table>
    <p style="margin-top:50px"><em>Arrêté la présente facture à la somme de {{ $total_lettres }}</em></p>
</body>
</html>
