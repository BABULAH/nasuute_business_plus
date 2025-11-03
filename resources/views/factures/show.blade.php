<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r shadow-md">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6 m-10 flex justify-center">
            <div class="bg-white shadow rounded-lg p-6 w-full max-w-6xl">

                <!-- Entête Facture -->
                <div class="flex justify-between items-start mb-6 flex-wrap">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">FACTURE N° {{ $facture->numero }}</h1>
                        <p class="text-sm text-gray-600">
                            Date de création : {{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : 'N/A' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <h2 class="font-bold text-xl text-gray-800">{{ $facture->client ?? 'N/A' }}</h2>
                        <p class="text-sm text-gray-600">{{ $facture->ville ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Tableau des produits -->
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-gray-300">
                        <thead class=" text-black">
                            <tr>
                                <th class="px-4 py-2 text-left">Désignation</th>
                                <th class="px-4 py-2 text-center">Quantité</th>
                                <th class="px-4 py-2 text-right">Prix U.</th>
                                <th class="px-4 py-2 text-right">Prix Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-blue-100 text-gray-900">
                            @forelse($facture->produits as $produit)
                                <tr class="border-b border-gray-300">
                                    <td class="px-4 py-2">{{ $produit->pivot->designation ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-center">{{ $produit->pivot->quantite ?? 0 }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($produit->pivot->prix_unitaire ?? 0, 0, ',', ' ') }} FCFA</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($produit->pivot->prix_total ?? 0, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Aucun produit associé à cette facture.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Totaux -->
                <div class="flex justify-end mt-6">
                    <div class="w-1/3 bg-white border border-gray-300 p-4">
                        <table class="w-full text-right">
                            <tr>
                                <td class="p-2 font-semibold border-b border-gray-300">Montant HT</td>
                                <td class="p-2 border-b border-gray-300">{{ number_format($facture->montant_ht ?? 0, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            <tr>
                                <td class="p-2 font-semibold border-b border-gray-300">TVA</td>
                                <td class="p-2 border-b border-gray-300">{{ number_format($facture->tva ?? 0, 0, ',', ' ') }} FCFA</td>
                            </tr>
                            <tr>
                                <td class="p-2 font-semibold border-b border-gray-300">Total TTC</td>
                                <td class="p-2 border-b border-gray-300 font-bold">{{ number_format($facture->total_ttc ?? 0, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex justify-between items-center flex-wrap gap-2">
                    <a href="{{ route('factures.index') }}"
                       class="inline-block text-white px-4 py-2 rounded hover:bg-gray-700 transition" style="background-color: #3eb489;">
                       Retour à la liste
                    </a>
                    <a href="{{ route('factures.download', $facture->id) }}" class="inline-block text-white px-4 py-2 rounded hover:bg-gray-700 transition" style="background-color: #3eb489;">
                        Télécharger en PDF
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
