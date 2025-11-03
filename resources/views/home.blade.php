<x-app-layout> 

    <div class="py-12 min-vh-100 d-flex justify-content-center align-items-center">
        <div class="max-w-7xl w-100 sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6">

                <div class="text-center mb-5">
                    <h1 class="fw-bold display-6">Bienvenue sur <span style="color:#3EB489;">NasutBusinessPlus</span></h1>
                    <p class="lead text-muted">Application de gestion de quincaillerie</p>
                </div>

                <div class="row g-4 justify-content-center">

                    <!-- Card Stock -->
                    <div class="col-md-6 col-12 d-flex justify-content-center">
                        <a href="{{ route('stock.index') }}" class="text-decoration-none w-100" style="max-width: 350px;">
                            <div class="card card-stock text-center h-100">
                                <div class="card-body d-flex flex-column justify-content-between align-items-center">
                                    <h5 class="card-title">Stock</h5>
                                    <p class="card-text">Consultez et gérez vos produits en stock.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card Devis -->
                    <div class="col-md-6 col-12 d-flex justify-content-center">
                        <a href="{{ route('devis.index') }}" class="text-decoration-none w-100" style="max-width: 350px;">
                            <div class="card card-devis text-center h-100">
                                <div class="card-body d-flex flex-column justify-content-between align-items-center">
                                    <h5 class="card-title">Devis</h5>
                                    <p class="card-text">Créez et gérez vos devis rapidement.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card Bordereau -->
                    <div class="col-md-6 col-12 d-flex justify-content-center">
                        <a href="{{ route('bordereaux.index') }}" class="text-decoration-none w-100" style="max-width: 350px;">
                            <div class="card card-bordereau text-center h-100">
                                <div class="card-body d-flex flex-column justify-content-between align-items-center">
                                    <h5 class="card-title">Bordereau de livraison</h5>
                                    <p class="card-text">Générez et suivez vos BL.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card Facture -->
                    <div class="col-md-6 col-12 d-flex justify-content-center">
                        <a href="{{ route('factures.index') }}" class="text-decoration-none w-100" style="max-width: 350px;">
                            <div class="card card-facture text-center h-100">
                                <div class="card-body d-flex flex-column justify-content-between align-items-center">
                                    <h5 class="card-title">Facture</h5>
                                    <p class="card-text">Créez et suivez vos factures facilement.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>

            </div> 
        </div> 
    </div> 

    <style>
        .card {
            height: 230px; /* ✅ même hauteur pour toutes les cartes */
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Effet hover fluide */
        .card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* Couleurs des cartes */
        .card-stock { background-color: #3EB489; }      /* vert menthe */
        .card-devis { background-color: #FF6F61; }      /* rouge saumon */
        .card-bordereau { background-color: #FFA500; }  /* orange */
        .card-facture { background-color: #1E90FF; }    /* bleu */

        .card-title, .card-text {
            color: #fff;
        }

        a.text-decoration-none:hover {
            text-decoration: none;
        }

        .min-vh-100 {
            min-height: 100vh;
        }

        /* Alignement et espacement uniformes */
        .row.g-4 {
            row-gap: 2rem;
        }

        /* Largeur uniforme des cartes */
        .card {
            width: 100%;
            max-width: 350px;
        }
    </style>
</x-app-layout>
