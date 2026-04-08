@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="hero-card p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <p class="text-uppercase text-primary fw-semibold mb-2">Dashboard</p>
                <h1 class="fw-bold mb-2">Vue d'ensemble de la bibliotheque</h1>
                <p class="text-muted mb-0">Suivi des livres, des emprunts et des disponibilites en temps reel.</p>
            </div>
            <div>
                <a href="{{ route('livres.create') }}" class="btn btn-primary px-4">Ajouter un livre</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Livres</p>
                <div class="stat-value">{{ $stats['livres'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Auteurs</p>
                <div class="stat-value">{{ $stats['auteurs'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Categories</p>
                <div class="stat-value">{{ $stats['categories'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Livres disponibles</p>
                <div class="stat-value text-success">{{ $stats['disponibles'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Lecteurs</p>
                <div class="stat-value">{{ $stats['lecteurs'] }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6">
            <div class="stat-card bg-white p-4 h-100">
                <p class="text-muted mb-2">Emprunts</p>
                <div class="stat-value">{{ $stats['emprunts'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="content-card bg-white p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Livres recents</h2>
                    <a href="{{ route('livres.index') }}" class="btn btn-outline-primary btn-sm">Voir tout</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Categorie</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($livresRecents as $livre)
                                <tr>
                                    <td>{{ $livre->titre }}</td>
                                    <td>{{ optional($livre->auteur)->nom }}</td>
                                    <td>{{ optional($livre->categorie)->nom }}</td>
                                    <td>{{ $livre->quantite }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Aucun livre disponible.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="content-card bg-white p-4 h-100">
                <h2 class="h4 mb-3">Derniers emprunts</h2>
                <div class="d-flex flex-column gap-3">
                    @forelse ($empruntsRecents as $emprunt)
                        <div class="border rounded-4 p-3">
                            <div class="fw-semibold">{{ optional($emprunt->livre)->titre ?? 'Livre inconnu' }}</div>
                            <div class="text-muted small">{{ optional($emprunt->lecteur)->nom ?? 'Lecteur inconnu' }}</div>
                            <div class="small mt-2">Retour prevu: {{ optional($emprunt->date_retour_prevue)?->format('d/m/Y') ?? 'Non renseigne' }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aucun emprunt enregistre.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
