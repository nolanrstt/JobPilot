@extends('layouts.app')

@section('title', 'Créer une offre')

@section('content')
    <h1 class="text-center my-4">✍️ Créer une nouvelle offre</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <form action="{{ route('offres.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre du poste</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>

                    <div class="mb-3">
                        <label for="entreprise_id" class="form-label">Entreprise</label>
                        <select class="form-select" id="entreprise_id" name="entreprise_id" required>
                        <option value="">-- Choisir une entreprise --</option>
                         @foreach($entreprises as $entreprise)
                        <option value="{{ $entreprise->id }}">{{ $entreprise->nom }}</option>
                        @endforeach
                        </select>
                    </div>


                    <div class="mb-3">
                        <label for="lieu" class="form-label">Lieu</label>
                        <input type="text" class="form-control" id="lieu" name="lieu" required>
                    </div>

                    <div class="mb-3">
                        <label for="renumeration" class="form-label">Rémunération</label>
                        <input type="text" class="form-control" id="renumeration" name="renumeration">
                    </div>

                    <div class="mb-3">
                        <label for="contrat" class="form-label">Type de contrat</label>
                        <select class="form-select" id="contrat" name="contrat" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="CDI">CDI</option>
                            <option value="CDD">CDD</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="duree" class="form-label">Durée</label>
                        <input type="text" class="form-control" id="duree" name="duree">
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Date de publication</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-cta btn-lg">🚀 Publier l'offre</button>
                        <a href="{{ route('offres.index') }}" class="btn btn-outline-secondary btn-lg ms-2">⬅ Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
