@extends('layouts.app')

@section('title', $livre->titre)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ $livre->titre }}</h1>
            <p class="text-muted mb-0">Detail du livre enregistre dans la bibliotheque.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('livres.edit', $livre) }}" class="btn btn-outline-primary">Editer</a>
            <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary">Retour</a>
        </div>
    </div>

    <div class="content-card bg-white p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <p class="text-muted mb-1">Auteur</p>
                <div class="fw-semibold">{{ optional($livre->auteur)->nom }} {{ optional($livre->auteur)->prenom }}</div>
            </div>
            <div class="col-md-6">
                <p class="text-muted mb-1">Categorie</p>
                <div class="fw-semibold">{{ optional($livre->categorie)->nom }}</div>
            </div>
            <div class="col-md-6">
                <p class="text-muted mb-1">Date de publication</p>
                <div class="fw-semibold">{{ optional($livre->date_publication)?->format('d/m/Y') }}</div>
            </div>
            <div class="col-md-6">
                <p class="text-muted mb-1">ISBN</p>
                <div class="fw-semibold">{{ $livre->isbn }}</div>
            </div>
            <div class="col-md-6">
                <p class="text-muted mb-1">Quantite disponible</p>
                <div class="fw-semibold">{{ $livre->quantite }}</div>
            </div>
        </div>
    </div>
@endsection
