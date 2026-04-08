@extends('layouts.app')

@section('title', 'Auteurs')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Auteurs</h1>
            <p class="text-muted mb-0">Ajoutez et consultez les auteurs disponibles dans la bibliotheque.</p>
        </div>
        <a href="{{ route('auteurs.create') }}" class="btn btn-primary">Creer un auteur</a>
    </div>

    <div class="content-card bg-white p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Date de naissance</th>
                        <th>Nationalite</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auteurs as $auteur)
                        <tr>
                            <td>{{ $auteur->nom }}</td>
                            <td>{{ $auteur->prenom }}</td>
                            <td>{{ optional($auteur->date_naissance)?->format('d/m/Y') }}</td>
                            <td>{{ $auteur->{'nationnalitÃ©'} }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Aucun auteur enregistre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
