@csrf

<div class="row g-3">
    <div class="col-12">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre', $livre->titre) }}" required>
        @error('titre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="auteur_id" class="form-label">Auteur</label>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small text-muted">Selection du livre</span>
            <a href="{{ route('auteurs.create') }}" class="small text-decoration-none">Creer un auteur</a>
        </div>
        <select class="form-select @error('auteur_id') is-invalid @enderror" id="auteur_id" name="auteur_id" required>
            <option value="">Selectionner</option>
            @foreach ($auteurs as $auteur)
                <option value="{{ $auteur->id }}" @selected(old('auteur_id', $livre->auteur_id) == $auteur->id)>{{ $auteur->nom }} {{ $auteur->prenom }}</option>
            @endforeach
        </select>
        @error('auteur_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="categorie_id" class="form-label">Categorie</label>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small text-muted">Classement du livre</span>
            <a href="{{ route('categories.create') }}" class="small text-decoration-none">Creer une categorie</a>
        </div>
        <select class="form-select @error('categorie_id') is-invalid @enderror" id="categorie_id" name="categorie_id" required>
            <option value="">Selectionner</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(old('categorie_id', $livre->categorie_id) == $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>
        @error('categorie_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="date_publication" class="form-label">Date de publication</label>
        <input type="date" class="form-control @error('date_publication') is-invalid @enderror" id="date_publication" name="date_publication" value="{{ old('date_publication', optional($livre->date_publication)->format('Y-m-d')) }}" required>
        @error('date_publication')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="isbn" class="form-label">ISBN</label>
        <input type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn" value="{{ old('isbn', $livre->isbn) }}" required>
        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="quantite" class="form-label">Quantite</label>
        <input type="number" min="0" class="form-control @error('quantite') is-invalid @enderror" id="quantite" name="quantite" value="{{ old('quantite', $livre->quantite ?? 1) }}" required>
        @error('quantite')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
