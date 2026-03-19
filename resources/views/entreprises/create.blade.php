@extends('layouts.app')

@section('title', 'Ajouter une entreprise')

@section('content')
<h1 class="text-center my-4">✍️ Ajouter une entreprise</h1>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg p-4">
            <form action="{{ route('entreprises.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>

                <div class="mb-3">
                    <label for="secteur" class="form-label">Secteur</label>
                    <input type="text" class="form-control" id="secteur" name="secteur">
                </div>

                <div class="mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville">
                </div>

                <div class="mb-3">
                    <label for="site_web" class="form-label">Site web</label>
                    <input type="url" class="form-control" id="site_web" name="site_web">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-cta btn-lg">🚀 Ajouter</button>
                    <a href="{{ route('entreprises.index') }}" class="btn btn-outline-secondary btn-lg ms-2">⬅ Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

