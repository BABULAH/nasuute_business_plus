<x-app-layout>
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>

        <!-- Contenu principal -->
        <div class="flex-1">
            <div class="container py-4">

                <!-- ===== Styles d'animation ===== -->
                <style>
                    @-webkit-keyframes bounceIt {
                        0%, 20%, 50%, 80%, 100% { -webkit-transform: translateY(0); transform: translateY(0); }
                        40% { -webkit-transform: translateY(-15px); transform: translateY(-15px); }
                        60% { -webkit-transform: translateY(-7px); transform: translateY(-7px); }
                    }
                    @keyframes bounceIt {
                        0%, 20%, 50%, 80%, 100% { -webkit-transform: translateY(0); transform: translateY(0); }
                        40% { -webkit-transform: translateY(-15px); transform: translateY(-15px); }
                        60% { -webkit-transform: translateY(-7px); transform: translateY(-7px); }
                    }

                    .alert.alert-warning.bounce-message {
                        display: inline-block;
                        -webkit-animation: bounceIt 1.4s cubic-bezier(.28,.84,.42,1) 0s 3;
                        animation: bounceIt 1.4s cubic-bezier(.28,.84,.42,1) 0s 3;
                        -webkit-animation-fill-mode: both;
                        animation-fill-mode: both;
                        border-radius: 12px;
                        font-size: 2rem;
                        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
                        padding-left: 1.25rem;
                        padding-right: 1.25rem;
                    }

                    .message-wrapper {
                        display: flex;
                        justify-content: center;
                        margin-bottom: 1rem;
                    }
                </style>
                <!-- ===== Fin Styles ===== -->

                <!-- Titre + Recherche + Création -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="fw-bold text-primary">
                        <i class="bi bi-truck"></i> B de Livraison
                    </h1>

                    <form action="{{ route('bordereaux.index') }}" method="GET" class="d-flex w-50 me-3">
                        <input type="text" name="client" class="form-control me-2" placeholder="Rechercher par client..." value="{{ request('client') }}">
                        <input type="date" name="date" class="form-control me-2" value="{{ request('date') }}">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>

                    <a href="{{ route('bordereaux.create') }}" 
                        class="btn shadow-sm rounded-pill px-4 py-2 text-white" 
                        style="background-color: #3EB489;">
                        <i class="bi bi-plus-circle me-1"></i> Créer un nouveau Bordereau
                    </a>
                </div>

                <!-- Message succès -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Message de recherche -->
                @if(isset($message))
                    <div class="message-wrapper">
                        <div class="alert alert-warning text-center fw-bold bounce-message">
                            {{ $message }}
                        </div>
                    </div>
                @endif

                <!-- Tableau -->
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th class="text-center" style="width: 470px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bordereaux as $bordereau)
                                    <tr>
                                        <td>{{ $bordereau->numero }}</td>
                                        <td>{{ $bordereau->client }}</td>
                                        <td>{{ \Carbon\Carbon::parse($bordereau->date)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('bordereaux.show', $bordereau->id) }}" class="btn btn-info btn-sm me-1">
                                                <i class="bi bi-eye"></i> Voir
                                            </a>
                                            <a href="{{ route('bordereaux.edit', $bordereau->id) }}" class="btn btn-warning btn-sm me-1">
                                                <i class="bi bi-pencil-square"></i> Modifier
                                            </a>
                                            <form action="{{ route('bordereaux.destroy', $bordereau->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce bordereau ?')">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form>
                                            <a href="{{ route('bordereaux.download', $bordereau->id) }}" class="btn btn-success btn-sm mt-1">
                                                <i class="bi bi-download"></i> Télécharger PDF
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Aucun bordereau trouvé.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-end mt-3">
                            {{ $bordereaux->links('pagination::bootstrap-5') }}
                        </div>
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
