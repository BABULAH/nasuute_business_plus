<x-app-layout>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r shadow-md">
        @include('partials.sidebar')
    </div>

    <!-- Contenu principal -->
    <div class="flex-1 p-6" style="background-color: #f5f5f5;">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard du Stock</h1>

        <!-- Cartes résumées -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 h-[32rem]">
            <!-- Total produits -->
            <div class="shadow-lg rounded-lg p-4 my-4 flex items-center justify-between" style="background-color: #3498db; color: #ffffff;">
                <div>
                    <p class="font-medium">Total des produits</p>
                    <p class="text-3xl font-bold">{{ $totalProducts }}</p>
                </div>
                <div class="text-4xl">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>

            <!-- Produits bientôt en rupture -->
            <div class="shadow-lg rounded-lg p-6 my-4 flex items-center justify-between" style="background-color: #f1c40f; color: #1f1f1f;">
                <div>
                    <p class="font-medium">Produits bientôt en rupture</p>
                    <p class="text-3xl font-bold">{{ $lowStockCount }}</p>
                </div>
                <div class="text-4xl">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>

            <!-- Produits en rupture -->
            <div class="shadow-lg rounded-lg p-6 my-4 flex items-center justify-between" style="background-color: #e74c3c; color: #ffffff;">
                <div>
                    <p class="font-medium">Produits en rupture</p>
                    <p class="text-3xl font-bold">{{ $outOfStockCount }}</p>
                </div>
                <div class="text-4xl">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>

        <!-- Cartes avec tableaux -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 my-4">

            <!-- Produits bientôt en rupture -->
            <div class="shadow-lg rounded-lg p-6 flex flex-col" style="background-color: #fff9e5; height: 40rem;">
                <h2 class="text-2xl font-bold mb-4" style="color: #f39c12;">Produits bientôt en rupture</h2>
                @if($lowStockProducts->isEmpty())
                    <p class="text-gray-500">Aucun produit bientôt en rupture.</p>
                @else
                    <div class="flex-1 overflow-y-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead style="background-color: #fde19a;">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #f39c12;">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #f39c12;">Quantité</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #f39c12;">Prix Unitaire</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($lowStockProducts as $produit)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $produit->nom }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $produit->unite }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} F CFA</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Produits en rupture -->
            <div class="shadow-lg rounded-lg p-6 flex flex-col" style="background-color: #ffe5e5; height: 40rem;">
                <h2 class="text-2xl font-bold mb-4" style="color: #c0392b;">Produits en rupture</h2>
                @if($outOfStockProducts->isEmpty())
                    <p class="text-gray-500">Aucun produit en rupture.</p>
                @else
                    <div class="flex-1 overflow-y-auto">
                        <table class="w-full divide-y divide-gray-200">
                            <thead style="background-color: #f7b0ab;">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #c0392b;">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider" style="color: #c0392b;">Prix Unitaire</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($outOfStockProducts as $produit)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $produit->nom }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ number_format($produit->prix_unitaire, 0, ',', ' ') }} F CFA</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</x-app-layout>
