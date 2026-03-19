@extends('layouts.app')

@section('title', 'Modifier candidat')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm p-4" style="max-width: 700px; margin: auto; border-radius: 20px;">
        <h1 class="mb-4 text-center">✏️ Modifier le candidat</h1>

        <form action="{{ route('candidats.update', $candidat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom" class="form-control" 
                           value="{{ old('nom', $candidat->nom) }}" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom', $candidat->prenom) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $candidat->email) }}" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Téléphone</label>
                    <input type="text" name="telephone" class="form-control"
                           value="{{ old('telephone', $candidat->telephone) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">CV (lien ou texte)</label>
                <textarea name="cv" class="form-control" rows="4">{{ old('cv', $candidat->cv) }}</textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('candidats.index') }}" class="btn" 
   style="background-color: #000; color: #fff; font-weight: 600; border-radius: 12px; padding: 10px 25px; text-decoration: none; display: inline-block; text-align: center;">
    ⬅ Retour
</a>

<button type="submit" class="btn" 
   style="background-color: #000; color: #fff; font-weight: 600; border-radius: 12px; padding: 10px 25px;">
    💾 Enregistrer
</button>

            </div>
        </form>
    </div>
</div>
@endsection
