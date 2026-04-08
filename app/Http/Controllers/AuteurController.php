<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;

class AuteurController extends Controller
{
    public function index()
    {
        return view('auteurs.index', [
            'auteurs' => Auteur::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('auteurs.create');
    }

    public function store(Request $request)
    {
        Auteur::create($request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
            'nationnalitÃ©' => ['required', 'string', 'max:255'],
        ]));

        return redirect()
            ->route('auteurs.index')
            ->with('success', 'Auteur cree avec succes.');
    }
}
