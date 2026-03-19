@extends('layouts.app')

@section('title', 'Modifier entreprise')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm p-4" style="max-width: 700px; margin: auto; border-radius: 20px;">
        <h1 class="mb-4 text-center">✏️ Modifier l’entreprise</h1>

        <form action="{{ route('entreprises.update', $entreprise->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nom</label>
                <input type="text" name="nom" class="form-control" 
                       value="{{ old('nom', $entreprise->nom) }}" required>
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label fw-semibold">Secteur</label>
                    <input type="text" name="secteur" class="form-control"
                           value="{{ old('secteur', $entreprise->secteur) }}">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('entreprises.index') }}" class="btn" 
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
