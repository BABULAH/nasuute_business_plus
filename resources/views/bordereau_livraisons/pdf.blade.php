<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: center; }
        th { background: #f1f1f1; }
        .header { display: flex; align-items: flex-start; margin-bottom: 20px; }
        .header img { width: 100px; margin-right: 15px; }
        .header-text { font-size: 13px; }
        .signature { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <!-- Logo -->
        <img src="{{ public_path('images/nasute_logo.jpg') }}" alt="Logo">

        <!-- Infos bordereau -->
        <div class="header-text">
            <h2>Bordereau N° {{ $bordereau->numero }}</h2>
            <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($bordereau->date)->format('d/m/Y') }}</p>
            <p><strong>Client :</strong> {{ $bordereau->client }}</p>
        </div>
    </div>

    <!-- Tableau des produits -->
    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bordereau->produits as $produit)
                <tr>
                    <td>{{ $produit->pivot->designation }}</td>
                    <td>{{ $produit->pivot->quantite }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature">
        <p>Signature</p>
        <p>_________________________</p>
    </div>
</body>
</html>
