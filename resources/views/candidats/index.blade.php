@extends('layouts.app')

@section('title', 'Candidats')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="mb-0">👤Liste des candidats</h1>
        <a href="{{ route('candidats.create') }}" class="btn btn-cta">➕ Ajouter un candidat</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @foreach($candidats as $candidat)
            <div class="col-md-4">
                <div class="card h-100 position-relative">
                    <!-- bouton supprimer -->
                    <form action="{{ route('candidats.destroy', $candidat) }}" method="POST" 
                          onsubmit="return confirm('Supprimer ce candidat ?')" 
                          class="position-absolute top-0 end-0 m-2">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center mt-3">
    <!-- Bouton Modifier -->
    <a href="{{ route('candidats.edit', $candidat->id) }}" 
       class="btn btn-warning btn-sm d-inline-flex align-items-center me-2">
        ✏️
    </a>

    <!-- Bouton Supprimer -->
    <form action="{{ route('candidats.destroy', $candidat->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center">
            🗑️
        </button>
    </form>
</div>


                    <a href="{{ route('candidats.show', $candidat) }}" class="text-decoration-none text-dark d-block">
                        <div class="card-body">
                            <h5 class="card-title" style="color:#000000;">{{ $candidat->prenom }} {{ $candidat->nom }}</h5>
                            <p class="card-text">📧 {{ $candidat->email }}</p>
                            <p class="card-text">📞 {{ $candidat->telephone ?? 'Non renseigné' }}</p>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
