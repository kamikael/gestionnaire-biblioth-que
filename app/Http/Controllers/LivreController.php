<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->when(request('recherche'), function ($query, $recherche) {
                $query->where(function ($builder) use ($recherche) {
                    $builder->where('titre', 'like', '%' . $recherche . '%')
                        ->orWhere('isbn', 'like', '%' . $recherche . '%');
                });
            })
            ->latest()
            ->get();

        return view('livres.index', compact('livres'));
    }

    public function create()
    {
        return view('livres.create', [
            'livre' => new Livre(),
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Livre::create($this->validateLivre($request));

        return redirect()
            ->route('livres.index')
            ->with('success', 'Livre cree avec succes.');
    }

    public function show(Livre $livre)
    {
        return view('livres.show', [
            'livre' => $livre->load(['auteur', 'categorie']),
        ]);
    }

    public function edit(Livre $livre)
    {
        return view('livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Livre $livre)
    {
        $livre->update($this->validateLivre($request, $livre));

        return redirect()
            ->route('livres.index')
            ->with('success', 'Livre mis a jour avec succes.');
    }

    public function destroy(Livre $livre)
    {
        $livre->delete();

        return redirect()
            ->route('livres.index')
            ->with('success', 'Livre supprime avec succes.');
    }

    private function validateLivre(Request $request, ?Livre $livre = null): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'exists:auteurs,id'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'date_publication' => ['required', 'date'],
            'isbn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('livres', 'isbn')->ignore($livre),
            ],
            'quantite' => ['required', 'integer', 'min:0'],
        ]);
    }
}
