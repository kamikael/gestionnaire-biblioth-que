@extends('layouts.app')

@section('title', 'Creer un auteur')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Creer un auteur</h1>
        <p class="text-muted mb-0">Ajoutez un nouvel auteur pour pouvoir l'utiliser dans les livres.</p>
    </div>

    <div class="content-card bg-white p-4">
        <form action="{{ route('auteurs.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="prenom" class="form-label">Prenom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom') }}" required>
                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="date_naissance" class="form-label">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror" value="{{ old('date_naissance') }}" required>
                    @error('date_naissance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="nationnalite" class="form-label">Nationalite</label>
                    <input type="text" id="nationnalite" name="nationnalitÃ©" class="form-control @error('nationnalitÃ©') is-invalid @enderror" value="{{ old('nationnalitÃ©') }}" required>
                    @error('nationnalitÃ©')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('auteurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
@endsection
