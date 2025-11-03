<x-app-layout>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 rounded">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">Nouveau devis</h3>
                        </div>
                        <div class="card-body">
                            <!-- Erreurs -->
                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('devis.store') }}" method="POST" id="form-devis">
    @csrf

    <!-- Client -->
    <div class="mb-3">
        <label for="client" class="form-label fw-bold">Client</label>
        <input type="text" name="client" id="client" class="form-control form-control-lg" placeholder="Nom du client" required>
    </div>

    <!-- Produits dynamiques -->
    <div id="produits-wrapper">
        <div class="produit-row d-flex mb-3 gap-3">
            <select name="produits[0][id]" class="form-select flex-grow-1 select-produit" required onchange="calculerTotal()">
                @foreach($produits as $produit)
                    <option value="{{ $produit->id }}" data-prix="{{ $produit->prix_unitaire }}">
                        {{ $produit->nom }} ({{ number_format($produit->prix_unitaire, 0, ',', ' ') }} FCFA)
                    </option>
                @endforeach
            </select>
            <input type="number" name="produits[0][quantite]" class="form-control w-25" value="1" min="1" required onchange="calculerTotal()">
        </div>
    </div>

    <!-- Ajouter produit -->
    <div class="mb-4">
        <button type="button" onclick="ajouterProduit()" class="btn btn-success btn-sm">
            + Ajouter un produit
        </button>
    </div>

    <!-- ✅ Bloc total -->
    <div class="border-top pt-3 mt-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="fw-bold mb-0">Total HT :</label>
            <span id="total_ht" class="fw-bold text-primary">0 FCFA</span>
        </div>

        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="tvaCheckbox" name="tva" onchange="calculerTotal()">
            <label class="form-check-label fw-bold" for="tvaCheckbox">Inclure TVA (18%)</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <label class="fw-bold mb-0">Total TTC :</label>
            <span id="total_ttc" class="fw-bold text-success">0 FCFA</span>
        </div>
    </div>

    <!-- Boutons -->
    <div class="d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-primary btn-lg">Créer le devis</button>
        <a href="{{ route('devis.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
    </div>
</form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    let index = 1;

    function initSelect2() {
        $('.select-produit').select2({
            placeholder: "Rechercher un produit...",
            allowClear: true,
            width: '100%'
        });
    }

    // Initialisation au chargement de la page
    $(document).ready(function() {
        initSelect2();
        calculerTotal(); // Calcul initial
    });

    // Fonction d’ajout dynamique d’un produit
    function ajouterProduit() {
        const wrapper = document.getElementById('produits-wrapper');
        const div = document.createElement('div');
        div.classList.add('produit-row', 'd-flex', 'mb-3', 'gap-3');

        div.innerHTML = `
            <select name="produits[${index}][id]" class="form-select flex-grow-1 select-produit" required onchange="calculerTotal()">
                @foreach($produits as $produit)
                    <option value="{{ $produit->id }}" data-prix="{{ $produit->prix_unitaire }}">
                        {{ $produit->nom }} ({{ number_format($produit->prix_unitaire, 0, ',', ' ') }} FCFA)
                    </option>
                @endforeach
            </select>
            <input type="number" name="produits[${index}][quantite]" class="form-control w-25" value="1" min="1" required onchange="calculerTotal()">
        `;

        wrapper.appendChild(div);
        index++;

        // Réinitialiser Select2 pour le nouveau champ
        $(div).find('.select-produit').select2({
            placeholder: "Rechercher un produit...",
            allowClear: true,
            width: '100%'
        });

        calculerTotal();
    }

    // ✅ Fonction de calcul du total HT, TVA et TTC
    function calculerTotal() {
        let totalHT = 0;

        // Parcourir tous les produits
        document.querySelectorAll('.produit-row').forEach(row => {
            const select = row.querySelector('.select-produit');
            const quantite = row.querySelector('input[type="number"]').value;
            const prix = select.options[select.selectedIndex]?.dataset.prix || 0;
            totalHT += parseFloat(prix) * parseFloat(quantite);
        });

        // Vérifier si TVA est cochée
        const tvaChecked = document.getElementById('tvaCheckbox')?.checked;
        const tva = tvaChecked ? totalHT * 0.18 : 0;
        const totalTTC = totalHT + tva;

        // Mettre à jour les champs d'affichage
        if (document.getElementById('total_ht'))
            document.getElementById('total_ht').innerText = `${totalHT.toLocaleString()} FCFA`;

        if (document.getElementById('total_ttc'))
            document.getElementById('total_ttc').innerText = `${totalTTC.toLocaleString()} FCFA`;
    }
</script>




</x-app-layout>
