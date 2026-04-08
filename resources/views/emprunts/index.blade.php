@extends('layouts.app')

@section('title', 'Emprunts')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Gestion des emprunts</h1>
        <p class="text-muted mb-0">Consultez rapidement les emprunts en cours et retournes.</p>
    </div>

    <div class="content-card bg-white p-4 mb-4">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="filtreLecteur" class="form-label">Lecteur</label>
                <input type="text" id="filtreLecteur" class="form-control" placeholder="Nom du lecteur">
            </div>
            <div class="col-12 col-md-4">
                <label for="filtreTitre" class="form-label">Livre</label>
                <input type="text" id="filtreTitre" class="form-control" placeholder="Titre du livre">
            </div>
            <div class="col-12 col-md-4">
                <label for="filtreStatut" class="form-label">Statut</label>
                <select id="filtreStatut" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="en_cours">En cours</option>
                    <option value="retourne">Retourne</option>
                </select>
            </div>
        </div>
    </div>

    <div class="content-card bg-white p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Lecteur</th>
                        <th>Livre</th>
                        <th>Date d'emprunt</th>
                        <th>Retour prevu</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody id="empruntsTable">
                    @forelse($emprunts as $emprunt)
                        @php($statut = $emprunt->statut ?? $emprunt->status ?? 'en_cours')
                        <tr class="emprunt-item">
                            <td class="lecteur">{{ $emprunt->lecteur }}</td>
                            <td class="titre">{{ $emprunt->titre }}</td>
                            <td>{{ optional($emprunt->date_emprunt)?->format('d/m/Y') ?? $emprunt->date_emprunt }}</td>
                            <td>{{ optional($emprunt->date_retour_prevue)?->format('d/m/Y') ?? $emprunt->date_retour_prevue ?? 'Non renseigne' }}</td>
                            <td class="statut">{{ $statut }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Aucun emprunt trouve.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const filtreLecteur = document.getElementById('filtreLecteur');
        const filtreTitre = document.getElementById('filtreTitre');
        const filtreStatut = document.getElementById('filtreStatut');
        const emprunts = document.querySelectorAll('.emprunt-item');

        function filtrerEmprunts() {
            const lecteur = filtreLecteur.value.toLowerCase();
            const titre = filtreTitre.value.toLowerCase();
            const statut = filtreStatut.value.toLowerCase();

            emprunts.forEach((emprunt) => {
                const lecteurText = emprunt.querySelector('.lecteur').textContent.toLowerCase();
                const titreText = emprunt.querySelector('.titre').textContent.toLowerCase();
                const statutText = emprunt.querySelector('.statut').textContent.toLowerCase();

                const visible = lecteurText.includes(lecteur)
                    && titreText.includes(titre)
                    && (statut === '' || statutText.includes(statut));

                emprunt.style.display = visible ? '' : 'none';
            });
        }

        filtreLecteur?.addEventListener('input', filtrerEmprunts);
        filtreTitre?.addEventListener('input', filtrerEmprunts);
        filtreStatut?.addEventListener('change', filtrerEmprunts);
    </script>
@endsection
