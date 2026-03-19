@extends('layouts.app')

@section('title', 'Modifier une offre')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm p-4" style="max-width: 700px; margin: auto; border-radius: 20px;">
        <h1 class="mb-4 text-center">✏️ Modifier l’offre</h1>

        <form action="{{ route('offres.update', $offre->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Titre</label>
                <input type="text" name="titre" class="form-control" 
                       value="{{ old('titre', $offre->titre) }}" required>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Lieu</label>
                    <input type="text" name="lieu" class="form-control"
                           value="{{ old('lieu', $offre->lieu) }}" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Type de contrat</label>
                    <input type="text" name="contrat" class="form-control"
                           value="{{ old('contrat', $offre->contrat) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Durée</label>
                    <input type="text" name="duree" class="form-control"
                           value="{{ old('duree', $offre->duree) }}">
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Rémunération</label>
                    <input type="text" name="renumeration" class="form-control"
                           value="{{ old('renumeration', $offre->renumeration) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Date</label>
                <input type="date" name="date" class="form-control"
                       value="{{ old('date', $offre->date) }}" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('offres.index') }}" class="btn" 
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
