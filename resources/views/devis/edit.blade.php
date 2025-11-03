<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le devis') }}
        </h2>
    </x-slot>

    <div class="container my-5">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 rounded">
                        <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Modifier devis N° {{ $devis->numero }}</h3>
                    </div>
                    <div class="card-body">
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

                        <form action="{{ route('devis.update', $devis->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Client -->
                            <div class="mb-3">
                                <label for="client" class="form-label fw-bold">Client</label>
                                <input type="text" name="client" id="client" class="form-control form-control-lg"
                                       value="{{ $devis->client }}" required>
                            </div>

                            <!-- Produits existants -->
                            <div id="produits-wrapper">
                                @foreach($devis->devisProduits as $index => $item)
                                    <div class="produit-row d-flex mb-3 gap-3 align-items-center">
                                        <input type="hidden" name="produits[{{ $index }}][ligne_id]" value="{{ $item->id }}">

                                        <select name="produits[{{ $index }}][id]" class="form-select flex-grow-1 select-produit" required>
                                            @foreach($produits as $produit)
                                                <option value="{{ $produit->id }}" 
                                                    {{ $produit->id == $item->produit_id ? 'selected' : '' }}>
                                                    {{ $produit->nom }} ({{ number_format($produit->prix_unitaire,0,',',' ') }} FCFA)
                                                </option>
                                            @endforeach
                                        </select>

                                        <input type="number" name="produits[{{ $index }}][quantite]" class="form-control w-25"
                                            value="{{ $item->quantite }}" min="1" required>

                                        <button type="button" class="btn btn-danger btn-sm" onclick="supprimerLigne(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Checkbox TVA -->
                            <div class="form-check form-switch mb-4">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    name="tva_appliquee" 
                                    id="tva_appliquee"
                                    {{ $devis->tva_appliquee ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="tva_appliquee">
                                    Appliquer la TVA (18%)
                                </label>
                            </div>



                            <!-- Ajouter produit -->
                            <div class="mb-4">
                                <button type="button" onclick="ajouterProduit()" class="btn btn-success btn-sm">
                                    + Ajouter un produit
                                </button>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary btn-lg">Mettre à jour</button>
                                <a href="{{ route('devis.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Dépendances Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Script pour gérer les produits dynamiques -->
    <script>
        let index = {{ $devis->devisProduits->count() }};

        function initSelect2() {
            $('.select-produit').select2({
                placeholder: "Rechercher un produit...",
                allowClear: true,
                width: '100%'
            });
        }

        $(document).ready(function() {
            initSelect2();
        });

        function ajouterProduit() {
            const wrapper = document.getElementById('produits-wrapper');
            const div = document.createElement('div');
            div.classList.add('produit-row', 'd-flex', 'mb-3', 'gap-3', 'align-items-center');

            div.innerHTML = `
                <input type="hidden" name="produits[${index}][ligne_id]" value="">
                <select name="produits[${index}][id]" class="form-select flex-grow-1 select-produit" required>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}">
                            {{ $produit->nom }} ({{ number_format($produit->prix_unitaire,0,',',' ') }} FCFA)
                        </option>
                    @endforeach
                </select>
                <input type="number" name="produits[${index}][quantite]" class="form-control w-25" value="1" min="1" required>
                <button type="button" class="btn btn-danger btn-sm" onclick="supprimerLigne(this)">
                    <i class="bi bi-trash"></i>
                </button>
            `;

            wrapper.appendChild(div);
            index++;

            $(div).find('.select-produit').select2({
                placeholder: "Rechercher un produit...",
                allowClear: true,
                width: '100%'
            });
        }

        // ✅ Supprimer une ligne
        function supprimerLigne(button) {
            button.closest('.produit-row').remove();
        }
    </script>

</x-app-layout>
