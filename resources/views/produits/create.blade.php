<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter un produit') }}
        </h2>
    </x-slot>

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
                            <h3 class="mb-0">Nouveau produit</h3>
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

                            <form action="{{ route('produits.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nom" class="form-label fw-bold">Nom</label>
                                    <input type="text" name="nom" id="nom" class="form-control form-control-lg" placeholder="Nom du produit" required>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea name="description" id="description" class="form-control form-control-lg" rows="4" placeholder="Description du produit"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="prix_unitaire" class="form-label fw-bold">Prix unitaire</label>
                                    <input type="number" name="prix_unitaire" id="prix_unitaire" class="form-control form-control-lg" step="0.01" required>
                                </div>

                                <div class="mb-3">
                                    <label for="unite" class="form-label fw-bold">Quantité</label>
                                    <input type="number" name="unite" id="unite" class="form-control form-control-lg" required>
                                </div>

                                <div class="mb-3">
                                    <label for="categorie_id" class="form-label fw-bold">Catégorie</label>
                                    <select name="categorie_id" id="categorie_id" class="form-select form-select-lg" required>
                                        <option value="">-- Sélectionnez une catégorie --</option>
                                        @foreach($categories as $categorie)
                                            <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success btn-lg">Enregistrer</button>
                                    <a href="{{ route('produits.index') }}" class="btn btn-secondary btn-lg">Annuler</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
