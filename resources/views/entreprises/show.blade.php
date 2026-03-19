@extends('layouts.app')

@section('title', $entreprise->nom)

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-6">
        <div class="card shadow-lg p-4">
            <h2 class="text-center mb-4" style="color:#0D1B8F;">{{ $entreprise->nom }}</h2>
            <p>💼 <strong>Secteur :</strong> {{ $entreprise->secteur ?? 'Non précisé' }}</p>
            <p>📍 <strong>Ville :</strong> {{ $entreprise->ville ?? 'Non précisée' }}</p>
            @if($entreprise->site_web)
                <p>🔗 <strong>Site web :</strong> <a href="{{ $entreprise->site_web }}" target="_blank">{{ $entreprise->site_web }}</a></p>
            @endif
            <div class="text-center mt-4">
                <a href="{{ route('entreprises.index') }}" class="btn btn-cta">⬅ Retour à la liste</a>
            </div>
        </div>
    </div>
</div>
@endsection
