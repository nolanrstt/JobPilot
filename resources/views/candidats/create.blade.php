@extends('layouts.app')

@section('title', 'Ajouter un candidat')

@section('content')
    <h1 class="text-center my-4">✍️ Ajouter un candidat</h1>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg p-4">
                <form action="{{ route('candidats.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" required>
                    </div>

                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control" id="telephone" name="telephone">
                    </div>

                    <div class="mb-3">
                        <label for="cv" class="form-label">CV (lien ou texte)</label>
                        <textarea class="form-control" id="cv" name="cv" rows="3"></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-cta btn-lg">🚀 Ajouter</button>
                        <a href="{{ route('candidats.index') }}" class="btn btn-outline-secondary btn-lg ms-2">⬅ Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
