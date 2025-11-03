<x-app-layout>
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1">
            <div class="container py-4">

                <!-- ===== styles d'animation ===== -->
                <style>
                    @-webkit-keyframes bounceIt {
                        0%, 20%, 50%, 80%, 100% { -webkit-transform: translateY(0); transform: translateY(0); }
                        40% { -webkit-transform: translateY(-15px); transform: translateY(-15px); }
                        60% { -webkit-transform: translateY(-7px); transform: translateY(-7px); }
                    }
                    @keyframes bounceIt {
                        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
                        40% { transform: translateY(-15px); }
                        60% { transform: translateY(-7px); }
                    }
                    .alert.alert-warning.bounce-message {
                        display: inline-block;
                        animation: bounceIt 1.4s cubic-bezier(.28,.84,.42,1) 0s 3;
                        animation-fill-mode: both;
                        border-radius: 12px;
                        font-size: 2rem;
                        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
                        padding: 0.75rem 1.25rem;
                    }
                    .message-wrapper { display: flex; justify-content: center; margin-bottom: 1rem; }
                </style>

                <!-- Titre + Formulaire de recherche + Bouton création -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                    <h1 class="fw-bold text-primary">
                        <i class="bi bi-receipt"></i> Factures
                    </h1>

                    <form action="{{ route('factures.index') }}" method="GET" class="d-flex w-50 me-3">
                        <input type="text" name="client" class="form-control me-2" placeholder="Rechercher par client..." value="{{ request('client') }}">
                        <input type="date" name="date_facture" class="form-control me-2" value="{{ request('date_facture') }}">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>

                    <a href="{{ route('factures.create') }}" 
                        class="btn shadow-sm rounded-pill px-4 py-2 text-white" 
                        style="background-color: #3EB489;">
                        <i class="bi bi-plus-circle me-1"></i> Créer un nouveau facture
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(isset($message))
                    <div class="message-wrapper">
                        <div class="alert alert-warning text-center fw-bold bounce-message">
                            {{ $message }}
                        </div>
                    </div>
                @endif

                <!-- Tableau des factures -->
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Client</th>
                                    <th>Date Facture</th>
                                    <th>Montant HT</th>
                                    <th>TVA</th>
                                    <th>Total TTC</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($factures as $facture)
                                    <tr>
                                        <td>{{ $facture->numero }}</td>
                                        <td>{{ $facture->client }}</td>
                                        <td>{{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ number_format($facture->montant_ht ?? 0, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ number_format($facture->tva ?? 0, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ number_format($facture->total_ttc ?? 0, 0, ',', ' ') }} FCFA</td>
                                        <td class="text-center">
                                            <a href="{{ route('factures.show', $facture->id) }}" class="btn btn-info btn-sm me-1">
                                                <i class="bi bi-eye"></i> Voir
                                            </a>
                                            <a href="{{ route('factures.edit', $facture->id) }}" class="btn btn-warning btn-sm me-1">
                                                <i class="bi bi-pencil-square"></i> Modifier
                                            </a>
                                            <form action="{{ route('factures.destroy', $facture->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cette facture ?')">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Aucune facture trouvée.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            {{ $factures->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        h1.display-5 { font-weight: 700; letter-spacing: 0.5px; }
        .table-hover tbody tr:hover { background-color: #f1f5f9; }
        .btn i { margin-right: 4px; }
        .card { border-radius: 12px; overflow: hidden; }
    </style>
    @endpush
</x-app-layout>
