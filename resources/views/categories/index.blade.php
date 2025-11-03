<x-app-layout>
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>
            <div class="container my-5">
                <!-- En-tête responsive -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                    <h1 class="fw-bold text-primary">
                        <i class="bi bi-card-list"></i> Catégories
                    </h1>

                    <!-- Formulaire recherche -->
                    <form action="{{ route('categories.index') }}" method="GET" class="d-flex flex-column flex-md-row w-100 w-md-50 gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par nom..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>

                    <!-- Bouton créer -->
                    <a href="{{ route('categories.create') }}" 
                        class="btn shadow-sm rounded-pill px-3 py-2 text-white align-self-start align-self-md-center" 
                        style="background-color: #3EB489;">
                            <i class="bi bi-plus-circle me-1"></i> Nouveau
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
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $categorie)
                                    <tr>
                                        <td>{{ $categorie->id }}</td>
                                        <td class="fw-bold">{{ $categorie->nom }}</td>
                                        <td>{{ $categorie->description ?? '-' }}</td>
                                       <td class="text-center">
    <!-- Version Desktop -->
    <div class="d-none d-md-flex justify-content-center gap-1">
        <a href="{{ route('categories.show', $categorie->id) }}" class="btn btn-info btn-sm">
            <i class="bi bi-eye"></i> Voir
        </a>
        <a href="{{ route('categories.edit', $categorie->id) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil-square"></i> Modifier
        </a>
        <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </form>
    </div>

    <!-- Version Mobile (Dropdown) -->
    <div class="dropdown d-md-none">
        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="actionsMenu{{ $categorie->id }}" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
        </button>
        <ul class="dropdown-menu" aria-labelledby="actionsMenu{{ $categorie->id }}">
            <li>
                <a class="dropdown-item" href="{{ route('categories.show', $categorie->id) }}">
                    <i class="bi bi-eye"></i> Voir
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('categories.edit', $categorie->id) }}">
                    <i class="bi bi-pencil-square"></i> Modifier
                </a>
            </li>
            <li>
                <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            </li>
        </ul>
    </div>
</td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Aucune catégorie trouvée.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            {{ $categories->links('pagination::bootstrap-5') }}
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
</style>
@endpush
</x-app-layout>
