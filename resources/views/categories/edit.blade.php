<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la catégorie') }}
        </h2>
    </x-slot>
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64">
            @include('partials.sidebar')
        </div>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 rounded">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">Modifier la catégorie</h3>
                        </div>
                        <div class="card-body">
                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('categories.update', $categorie->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="nom" class="form-label fw-bold">Nom</label>
                                    <input type="text" name="nom" id="nom" class="form-control form-control-lg" value="{{ $categorie->nom }}" placeholder="Nom de la catégorie" required>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea name="description" id="description" class="form-control form-control-lg" rows="4" placeholder="Description de la catégorie">{{ $categorie->description }}</textarea>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-success btn-lg">Mettre à jour</button>
                                    <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-lg">Retour</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
