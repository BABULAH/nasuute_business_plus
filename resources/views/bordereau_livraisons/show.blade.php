<x-app-layout>

    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r shadow-md">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6 m-10 flex justify-center">
            <div class="bg-white shadow rounded-lg p-6 w-full max-w-6xl">

                <!-- Entête -->
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">BORDEREAU N° {{ $bordereau->numero }}</h1>
                        <p class="text-sm text-gray-600">Date : {{ \Carbon\Carbon::parse($bordereau->date)->format('d/m/Y') }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="font-bold text-xl text-gray-800">{{ $bordereau->client }}</h2>
                        <p class="text-sm text-gray-600">{{ $bordereau->ville }}</p>
                    </div>
                </div>

                <!-- Tableau produits -->
                <!-- Tableau produits -->
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-2 text-left">Désignation</th>
                                <th class="px-4 py-2 text-center">Quantité</th>
                                <th class="px-4 py-2 text-center">Prix unitaire</th>
                            </tr>
                        </thead>
                        <tbody class="bg-blue-100 text-gray-900">
                            @forelse($bordereau->produits as $produit)
                                <tr class="border-b border-gray-300">
                                    <td class="px-4 py-2">{{ $produit->pivot->designation }}</td>
                                    <td class="px-4 py-2 text-center">{{ $produit->pivot->quantite }}</td>
                                    <td class="px-4 py-2 text-center">{{ number_format($produit->pivot->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                    
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-gray-500">Aucun produit dans ce bordereau</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <!-- Boutons d'action -->
                <div class="mt-6 flex justify-between items-center">
                <!-- Bouton retour -->
                <a href="{{ route('bordereaux.index') }}"
                class="inline-block text-white px-4 py-2 rounded hover:bg-gray-700 transition" style="background-color: #3eb489;">
                    Retour à la liste
                </a>

                <!-- ✅ Bouton télécharger PDF -->
                <a href="{{ route('bordereaux.download', $bordereau->id) }}"
                class="inline-block  text-white px-4 py-2 rounded hover:bg-blue-700 transition" style="background-color: #3eb489;">
                Télécharger PDF
                </a>
            </div>


            </div>
        </div>
    </div>

</x-app-layout>
