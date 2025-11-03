<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r shadow-md">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 p-6 m-10 flex justify-center">
            <div class="bg-white shadow rounded-lg p-6 w-full max-w-4xl">

                <!-- Titre -->
                <h1 class="text-2xl font-bold text-gray-800 mb-6">
                    Modifier le Bordereau N° {{ $bordereaux->numero }}
                </h1>

                <!-- Formulaire -->
                <form action="{{ route('bordereaux.update', $bordereaux->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Client -->
                    <div class="mb-4">
                        <label for="client" class="block text-gray-700 font-semibold">Client</label>
                        <input type="text" name="client" id="client"
                               value="{{ old('client', $bordereaux->client) }}"
                               class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>

                    <!-- Ville -->
                    <div class="mb-4">
                        <label for="ville" class="block text-gray-700 font-semibold">Ville</label>
                        <input type="text" name="ville" id="ville"
                               value="{{ old('ville', $bordereaux->ville) }}"
                               class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>

                    <!-- Date -->
                    <div class="mb-4">
                        <label for="date" class="block text-gray-700 font-semibold">Date</label>
                        <input type="date" name="date" id="date"
                               value="{{ old('date', $bordereaux->date) }}"
                               class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                    </div>

                    <!-- Produits -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold">Produits</label>
                        <table class="w-full border">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="px-4 py-2 text-left">Désignation</th>
                                    <th class="px-4 py-2 text-center">Quantité</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bordereaux->produits as $produit)
                                    <tr>
                                        <td class="border px-4 py-2">
                                            <input type="text" name="produits[{{ $loop->index }}][designation]"
                                                   value="{{ old("produits.$loop->index.designation", $produit->pivot->designation) }}"
                                                   class="w-full border rounded px-2 py-1">
                                        </td>
                                        <td class="border px-4 py-2">
                                            <input type="number" name="produits[{{ $loop->index }}][quantite]"
                                                   value="{{ old("produits.$loop->index.quantite", $produit->pivot->quantite) }}"
                                                   class="w-full border rounded px-2 py-1 text-center">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Boutons -->
                    <div class="mt-6 flex justify-between">
                        <a href="{{ route('bordereaux.index') }}"
                           class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                            Annuler
                        </a>
                        <button type="submit"
                                class="bg-gray-800 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                            Enregistrer
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
