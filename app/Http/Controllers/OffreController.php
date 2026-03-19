<?php

namespace App\Http\Controllers;

use App\Models\Offres;
use App\Models\Entreprise;
use App\Models\Candidat;
use Illuminate\Http\Request;

class OffreController extends Controller
{

    public function edit($id)
{
    $offre = Offres::findOrFail($id);
    return view('offres.edit', compact('offre'));
}

public function update(Request $request, $id)
{
    $offre = Offres::findOrFail($id);

    $request->validate([
        'titre' => 'required|string|max:255',
        'lieu' => 'required|string|max:255',
        'contrat' => 'required|string|max:255',
        'renumeration' => 'nullable|string',
        'duree' => 'nullable|string',
        'date' => 'required|date',
    ]);

    $offre->update($request->all());

    return redirect()->route('offres.index')->with('success', 'Offre modifiée avec succès ✅');
}

    public function index()
    {
        $offres = Offres::all();
        return view('offres.index', compact('offres'));
    }

    public function show($id)
{
    $offre = Offres::with(['entreprise', 'candidats'])->findOrFail($id);
    $candidats = Candidat::all();
    return view('offres.show', compact('offre', 'candidats'));
}


public function postuler(Request $request, Offres $offre)
{
    $request->validate([
        'candidat_id' => 'required|exists:candidats,id',
    ]);

    // Éviter de dupliquer la candidature
    if ($offre->candidats()->where('candidat_id', $request->candidat_id)->exists()) {
        return back()->with('warning', '⚠️  Ce candidat a déjà postulé à cette offre.');
    }

    $offre->candidats()->attach($request->candidat_id);

    return back()->with('success', '✅ Le candidat a bien postulé à cette offre !');
}



    public function create()
    {
    $entreprises = \App\Models\Entreprise::all();
    return view('offres.create', compact('entreprises'));
    }



    public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'entreprise_id' => 'required|exists:entreprises,id',
        'lieu' => 'nullable|string|max:255',
        'renumeration' => 'nullable|string|max:255',
        'contrat' => 'nullable|string|max:255',
        'duree' => 'nullable|string|max:255',
        'date' => 'nullable|date',
    ]);

    \App\Models\Offres::create($validated);

    return redirect()->route('offres.index')->with('success', 'Offre créée avec succès');
}


    public function destroy(Offres $offre)
{
    $offre->delete();
    return redirect()->route('offres.index')
    ->with('success', '❌ Offre supprimée avec succès');
}

}
