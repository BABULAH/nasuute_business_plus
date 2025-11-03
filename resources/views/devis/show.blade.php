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
                        <h1 class="text-2xl font-bold text-gray-800">DEVIS N° {{ $devis->numero }}</h1>
                        <p class="text-sm text-gray-600">
                            Date de création : {{ $devis->date_creation->format('d/m/Y') }}
                        </p>
                        <p class="text-sm text-gray-600">
                            Date d’échéance : {{ $devis->date_echeance ? $devis->date_echeance->format('d/m/Y') : 'N/A' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <h2 class="font-bold text-xl text-gray-800">{{ $devis->client }}</h2>
                        <p class="text-sm text-gray-600">SENEGAL</p>
                    </div>
                </div>

                <!-- Tableau des produits -->
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class="bg-blue-900 text-white">
                            <tr>
                                <th class="px-4 py-2 text-left">Désignation</th>
                                <th class="px-4 py-2 text-center">Quantité</th>
                                <th class="px-4 py-2 text-right">Prix U.</th>
                                <th class="px-4 py-2 text-right">Prix HT</th>
                            </tr>
                        </thead>
                        <tbody class="bg-blue-100 text-gray-900">
                            @forelse($devis->devisProduits as $item)
                                <tr class="border-b border-gray-300">
                                    <td class="px-4 py-2">{{ $item->produit->nom ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-center">{{ $item->quantite }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($item->prix_unitaire, 0, ',', ' ') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($item->prix_total, 0, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Aucun produit associé à ce devis.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Totaux -->
                <div class="flex justify-between items-start mt-6">
                    <!-- Texte total en lettres -->
                    <div class="bg-white border border-black px-6 py-4 w-1/2 mr-4">
                        <p class="text-center font-semibold">
                            Arrêté le présent devis à la somme de {{ $totalLettres }}
                        </p>
                    </div>

                    <!-- Bloc totaux -->
                    <div class="w-1/3 bg-white border border-gray-300">
                        <table class="w-full text-right">
                            <tr>
                                <td class="p-2 font-semibold border-b border-gray-300">Montant HT</td>
                                <td class="p-2 border-b border-gray-300">{{ number_format($montant_ht, 0, ',', ' ') }}</td>
                            </tr>

                            @if($devis->tva_appliquee)
                                <tr>
                                    <td class="p-2 font-semibold border-b border-gray-300">TVA (18%)</td>
                                    <td class="p-2 border-b border-gray-300">{{ number_format($tva, 0, ',', ' ') }}</td>
                                </tr>
                                <tr>
                                    <td class="p-2 font-semibold border-b border-gray-300">TOTAL TTC</td>
                                    <td class="p-2 border-b border-gray-300">{{ number_format($total_ttc, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="p-2 font-semibold border-b border-gray-300">TOTAL TTC</td>
                                    <td class="p-2 border-b border-gray-300">{{ number_format($montant_ht, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('devis.index') }}"
                       class="inline-block text-white px-4 py-2 rounded hover:bg-gray-700 transition" style="background-color: #3eb489;">
                       Retour à la liste
                    </a>

                    <a href="{{ route('devis.download', $devis->id) }}"
                       class="inline-block text-white px-4 py-2 rounded hover:bg-blue-700 transition" style="background-color: #3eb489;">
                       Télécharger le PDF
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
