@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Categories</h1>
            <p class="text-muted mb-0">Organisez les livres par categories pour mieux structurer le catalogue.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Creer une categorie</a>
    </div>

    <div class="content-card bg-white p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $categorie)
                        <tr>
                            <td>{{ $categorie->nom }}</td>
                            <td>{{ $categorie->description ?: 'Aucune description' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">Aucune categorie enregistree.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
