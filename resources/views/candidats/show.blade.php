@extends('layouts.app')

@section('title', $candidat->prenom . ' ' . $candidat->nom)

@section('content')
    <div class="row justify-content-center my-5">
        <div class="col-md-6">
            <div class="card shadow-lg p-4">
                <h2 class="text-center mb-4" style="color:#ff9a9e;">{{ $candidat->prenom }} {{ $candidat->nom }}</h2>
                <p>📧 <strong>Email :</strong> {{ $candidat->email }}</p>
                <p>📞 <strong>Téléphone :</strong> {{ $candidat->telephone ?? 'Non renseigné' }}</p>
                <p>📄 <strong>CV :</strong> {{ $candidat->cv ?? 'Aucun CV fourni' }}</p>

                <div class="text-center mt-4">
                    <a href="{{ route('candidats.index') }}" class="btn btn-cta">⬅ Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
@endsection
