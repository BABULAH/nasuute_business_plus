<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails de la catégorie') }}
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
                <h1 class="text-2xl font-bold mb-4 text-gray-800">Catégorie : {{ $categorie->nom }}</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-green-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">ID</h3>
                        <p class="text-gray-900">{{ $categorie->id }}</p>
                    </div>

                    <div class="bg-blue-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Nom</h3>
                        <p class="text-gray-900">{{ $categorie->nom }}</p>
                    </div>

                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
                        <p class="text-gray-900">{{ $categorie->description ?? '-' }}</p>
                    </div>

                    <!-- Si tu veux afficher les produits liés à la catégorie -->
                    @if($categorie->produits && $categorie->produits->count())
                        <div class="bg-purple-100 p-4 rounded-lg md:col-span-2">
                            <h3 class="font-semibold text-gray-700 mb-2">Produits associés</h3>
                            <ul class="list-disc list-inside text-gray-900">
                                @foreach($categorie->produits as $produit)
                                    <li>{{ $produit->nom }} (Quantité : {{ $produit->pivot->quantite ?? '-' }})</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="mt-6">
                    <a href="{{ route('categories.index') }}" class="inline-block bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
