<x-app-layout>
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-9">
                    <div class="card shadow-sm border-0 rounded">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">Nouvelle facture</h3>
                        </div>
                        <div class="card-body">
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('factures.store') }}" method="POST">
                                @csrf

                                <!-- Client -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Client</label>
                                    <input type="text" name="client" class="form-control" placeholder="Nom du client" required>
                                </div>

                                <!-- Ville -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Ville</label>
                                    <input type="text" name="ville" class="form-control" placeholder="Ville du client" required>
                                </div>

                                <!-- Devis (facultatif) -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Associer à un devis (optionnel)</label>
                                    <select name="devis_id" class="form-select">
                                        <option value="">-- Aucun --</option>
                                        @foreach($devis as $d)
                                            <option value="{{ $d->id }}">Devis N°{{ $d->id }} - {{ $d->client }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Produits -->
                                <div id="produits-wrapper">
                                    <div class="produit-row d-flex mb-3 gap-3">
                                        <select name="produits[0][id]" class="form-select flex-grow-1" required>
                                            @foreach($produits as $produit)
                                                <option value="{{ $produit->id }}">{{ $produit->nom }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="produits[0][quantite]" class="form-control w-25" value="1" min="1" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <button type="button" onclick="ajouterProduit()" class="btn btn-success btn-sm">
                                        + Ajouter un produit
                                    </button>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary btn-lg">Créer la facture</button>
                                    <a href="{{ route('factures.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        let index = 1;
        function ajouterProduit() {
            const wrapper = document.getElementById('produits-wrapper');
            const div = document.createElement('div');
            div.classList.add('produit-row', 'd-flex', 'mb-3', 'gap-3');

            div.innerHTML = `
                <select name="produits[${index}][id]" class="form-select flex-grow-1" required>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}">{{ $produit->nom }}</option>
                    @endforeach
                </select>
                <input type="number" name="produits[${index}][quantite]" class="form-control w-25" value="1" min="1" required>
            `;
            wrapper.appendChild(div);
            index++;
        }
    </script>
</x-app-layout>
 