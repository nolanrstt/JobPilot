<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{

    public function edit($id)
{
    $entreprise = Entreprise::findOrFail($id);
    return view('entreprises.edit', compact('entreprise'));
}

    public function update(Request $request, $id)
{
    $entreprise = Entreprise::findOrFail($id);

    $request->validate([
        'nom' => 'required|string|max:255',
        'secteur' => 'nullable|string|max:255',
        'adresse' => 'nullable|string|max:255',
    ]);

    $entreprise->update($request->all());

    return redirect()->route('entreprises.index')
                     ->with('success', 'Entreprise mise à jour avec succès ✅');
}

    public function index()
    {
        $entreprises = Entreprise::all();
        return view('entreprises.index', compact('entreprises'));
    }

    public function show(Entreprise $entreprise)
    {
        return view('entreprises.show', compact('entreprise'));
    }

    public function create()
    {
        return view('entreprises.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'secteur' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'site_web' => 'nullable|url|max:255',
        ]);
        

        Entreprise::create($validated);

        return redirect()->route('entreprises.index')->with('success', '✅ Entreprise créée avec succès');
    }

    public function destroy(Entreprise $entreprise)
    {
        $entreprise->delete();
        return redirect()->route('entreprises.index')->with('success', '❌ Entreprise supprimée');
    }
}
