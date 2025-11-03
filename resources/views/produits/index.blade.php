<x-app-layout>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="container my-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-primary">
                    <i class="bi bi-box"></i> Produits
                </h1>

                <form action="{{ route('produits.index') }}" method="GET" class="d-flex w-50 me-3">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher par nom..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
                </form>

                <a href="{{ route('produits.create') }}" 
                    class="btn shadow-sm rounded-pill px-4 py-2 text-white" 
                    style="background-color: #3EB489;">
                        <i class="bi bi-plus-circle me-1"></i> Créer un nouveau Produit
                </a>
            </div>


            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Catégorie</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produits as $produit)
                                <tr class="produit-row">
                                    <td>{{ $produit->id }}</td>
                                    <td class="fw-bold text-truncate produit-nom" style="max-width: 150px;">{{ $produit->nom }}</td>
                                    <td class="text-truncate" style="max-width: 250px;">{{ $produit->description ?? '-' }}</td>
                                    <td>{{ $produit->prix_unitaire }}</td>
                                    <td>{{ $produit->unite }}</td>
                                    <td>{{ $produit->categorie->nom ?? '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('produits.show', $produit->id) }}" class="btn btn-info btn-sm me-1">
                                            <i class="bi bi-eye"></i> Voir
                                        </a>
                                        <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i> Modifier
                                        </a>
                                        <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Aucun produit trouvé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-end mt-3">
                        {{ $produits->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('styles')
<style>
    h1.display-5 {
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .table-hover tbody tr:hover {
        background-color: #f1f5f9;
    }
    .btn i {
        margin-right: 4px;
    }
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .text-truncate {
        white-space: nowrap;      
        overflow: hidden;         
        text-overflow: ellipsis;  
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchProduit');
    const rows = document.querySelectorAll('.produit-row');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.trim().toLowerCase();

        rows.forEach(row => {
            const nom = row.querySelector('.produit-nom').textContent.toLowerCase();
            // Recherche dans le nom (peut remplacer 'nom.includes(searchTerm)' par 'nom.startsWith(searchTerm)' si tu veux)
            if (nom.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endpush


</x-app-layout>
