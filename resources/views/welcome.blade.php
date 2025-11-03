<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Gestion App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column justify-content-center align-items-center vh-100">

    <h1 class="mb-5">Bienvenue sur l'application</h1>

    <div class="d-flex flex-wrap gap-3">
        <a href="{{ route('bordereau.index') }}" class="btn btn-primary">Bordereaux de livraison</a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Catégories</a>
        <a href="{{ route('devis.index') }}" class="btn btn-success">Devis</a>
        <a href="{{ route('facture.index') }}" class="btn btn-danger">Factures</a>
        <a href="{{ route('produits.index') }}" class="btn btn-warning">Produits</a>
        <a href="{{ route('users.index') }}" class="btn btn-dark">Utilisateurs</a>
    </div>

</body>
</html>
