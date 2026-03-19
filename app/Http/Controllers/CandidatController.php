<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

class CandidatController extends Controller

{
    public function edit($id)
{
    $candidat = Candidat::findOrFail($id);
    return view('candidats.edit', compact('candidat'));
}

public function update(Request $request, $id)
{
    $candidat = Candidat::findOrFail($id);

    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'telephone' => 'nullable|string|max:20',
        'cv' => 'nullable|string',
    ]);

    $candidat->update($request->all());

    return redirect()->route('candidats.index')->with('success', 'Candidat modifié avec succès ✅');
}

    public function index()
    {
        $candidats = Candidat::all();
        return view('candidats.index', compact('candidats'));
    }

    public function show(Candidat $candidat)
    {
        return view('candidats.show', compact('candidat'));
    }

    public function create()
    {
        return view('candidats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:candidats',
            'telephone' => 'nullable|string|max:20',
            'cv' => 'nullable|string',
        ]);

        Candidat::create($validated);

        return redirect()->route('candidats.index')->with('success', '✅ Candidat ajouté avec succès');
    }

    public function destroy(Candidat $candidat)
    {
        $candidat->delete();
        return redirect()->route('candidats.index')->with('success', '❌ Candidat supprimé');
    }
}
