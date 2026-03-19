@extends('layouts.app')

@section('title', 'Entreprises')

@section('content')
<div class="d-flex justify-content-between align-items-center my-4">
    <h1 class="mb-0">🏢 Entreprises</h1>
    <a href="{{ route('entreprises.create') }}" class="btn btn-cta">➕ Ajouter une entreprise</a>
</div>

@if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
@endif

<div class="row g-4">
    @foreach($entreprises as $entreprise)
        <div class="col-md-4">
            <div class="card h-100 position-relative">
                <!-- Supprimer -->
                <form action="{{ route('entreprises.destroy', $entreprise) }}" method="POST"
                      onsubmit="return confirm('Supprimer cette entreprise ?')"
                      class="position-absolute top-0 end-0 m-2">
                    @csrf
                    @method('DELETE')   
                    <!-- Bouton Modifier -->
<a href="{{ route('entreprises.edit', $entreprise->id) }}" 
   class="btn btn-warning btn-sm d-inline-flex align-items-center">
    ✏️
</a>

<!-- Bouton Supprimer -->
<form action="{{ route('entreprises.destroy', $entreprise->id) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center">
        🗑️
    </button>
</form>
                <a href="{{ route('entreprises.show', $entreprise) }}" class="text-decoration-none text-dark d-block">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#000000;">{{ $entreprise->nom }}</h5>
                        <p class="card-text">💼 {{ $entreprise->secteur ?? 'Secteur non précisé' }}</p>
                        <p class="card-text">📍 {{ $entreprise->ville ?? 'Ville non précisée' }}</p>
                        @if($entreprise->site_web)
                            <p class="card-text">🔗 <a href="{{ $entreprise->site_web }}" target="_blank">{{ $entreprise->site_web }}</a></p>
                        @endif
                    </div>
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection
