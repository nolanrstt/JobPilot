@extends('layouts.app')

@section('title', 'Offres d\'emploi')

@section('content')
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="mb-0">🌠 Offres d'emploi disponibles</h1>
        <a href="{{ route('offres.create') }}" class="btn btn-cta"> ➕ Ajouter une offre</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @foreach($offres as $offre)
            <div class="col-md-4">
                <div class="card h-100 position-relative">
                    <!-- Bouton suppression -->
                    <form action="{{ route('offres.destroy', $offre) }}" method="POST" 
                          onsubmit="return confirm('⚠️ Voulez-vous vraiment supprimer cette offre ?')" 
                          class="position-absolute top-0 end-0 m-2">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center mt-3">
    <!-- Bouton Modifier -->
    <a href="{{ route('offres.edit', $offre->id) }}" 
       class="btn btn-warning btn-sm d-inline-flex align-items-center me-2">
        ✏️
    </a>

    <!-- Bouton Supprimer -->
    <form action="{{ route('offres.destroy', $offre->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center">
            🗑️
        </button>
    </form>
</div>


                    <a href="{{ route('offres.show', $offre) }}" class="text-decoration-none text-dark d-block">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title" style="color: #000000;">{{ $offre['titre'] }}</h5>

                                <p class="card-text mb-2">
                                    🏢 <strong>{{ $offre->entreprise->nom ?? 'Entreprise inconnue' }}</strong>
                                </p>

                                <p class="card-text mb-1">
                                    📍 {{ $offre['lieu'] }}
                                </p>

                                <p class="card-text mb-1">
                                    💰 {{ $offre['renumeration'] }}
                                </p>

                                <p class="card-text mb-1">
                                    📝
                                    @if($offre['contrat'] === 'CDI')
                                        <span class="badge badge-cdi">CDI</span>
                                    @else
                                        <span class="badge badge-cdd">CDD</span>
                                    @endif
                                </p>

                                <p class="card-text mb-1">
                                    ⏳ Durée : <strong>{{ $offre['duree'] ?? 'Non précisée' }}</strong>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer text-center text-muted">
                            📅 {{ \Carbon\Carbon::parse($offre['date'])->format('d/m/Y') }}
                        </div>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
