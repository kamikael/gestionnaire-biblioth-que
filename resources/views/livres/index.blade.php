@extends('layouts.app')

@section('title', 'Livres')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Gestion des livres</h1>
            <p class="text-muted mb-0">Creation, modification et suppression des livres de la bibliotheque.</p>
        </div>
        <a href="{{ route('livres.create') }}" class="btn btn-primary">Creer un livre</a>
    </div>

    <div class="content-card bg-white p-4 mb-4">
        <form action="{{ route('livres.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-8">
                <label for="recherche" class="form-label">Recherche</label>
                <input
                    type="text"
                    class="form-control"
                    id="recherche"
                    name="recherche"
                    value="{{ request('recherche') }}"
                    placeholder="Titre ou ISBN"
                >
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100">Filtrer</button>
                <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary w-100">Reinitialiser</a>
            </div>
        </form>
    </div>

    <div class="content-card bg-white p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Categorie</th>
                        <th>Publication</th>
                        <th>ISBN</th>
                        <th>Quantite</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livres as $livre)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $livre->titre }}</div>
                                <a href="{{ route('livres.show', $livre) }}" class="small text-decoration-none">Voir le detail</a>
                            </td>
                            <td>{{ optional($livre->auteur)->nom }}</td>
                            <td>{{ optional($livre->categorie)->nom }}</td>
                            <td>{{ optional($livre->date_publication)?->format('d/m/Y') }}</td>
                            <td>{{ $livre->isbn }}</td>
                            <td>{{ $livre->quantite }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary">Editer</a>
                                    <form action="{{ route('livres.destroy', $livre) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun livre trouve.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
