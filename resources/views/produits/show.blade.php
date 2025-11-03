<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du produit') }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r shadow-md">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4 text-gray-800">Produit : {{ $produit->nom }}</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">ID</h3>
                        <p class="text-gray-900">{{ $produit->id }}</p>
                    </div>

                    <div class="bg-blue-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Nom</h3>
                        <p class="text-gray-900">{{ $produit->nom }}</p>
                    </div>

                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
                        <p class="text-gray-900">{{ $produit->description }}</p>
                    </div>

                    <div class="bg-purple-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Prix unitaire</h3>
                        <p class="text-gray-900">{{ $produit->prix_unitaire }} FCFA</p>
                    </div>

                    <div class="bg-red-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Quantité</h3>
                        <p class="text-gray-900">{{ $produit->unite }}</p>
                    </div>

                    <div class="bg-indigo-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Catégorie</h3>
                        <p class="text-gray-900">{{ $produit->categorie->nom ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('produits.index') }}" class="inline-block bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
