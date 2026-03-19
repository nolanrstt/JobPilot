@extends('layouts.app')

@section('title', 'Détail de l\'offre')

@section('content')
<div class="container py-5">

    {{-- Messages de succès / avertissement --}}
    @if(session('success'))
        <div class="alert alert-success text-center w-75 mx-auto mb-4 rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning text-center w-75 mx-auto mb-4 rounded-3 shadow-sm">
            {{ session('warning') }}
        </div>
    @endif

    {{-- Carte de l'offre --}}
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <h1 class="card-title text-center mb-4" style="color:#000000;">{{ $offre->titre }}</h1>

            <h5 class="mb-3" style="color:#000000;">🏢 {{ $offre->entreprise->nom ?? 'Entreprise non renseignée' }}</h5>

            <p class="fs-5 mb-1">📍 <strong>Lieu :</strong> {{ $offre->lieu }}</p>
            <p class="fs-5 mb-1">💰 <strong>Rémunération :</strong> {{ $offre->renumeration }}</p>
            <p class="fs-5 mb-1">📝 <strong>Type de contrat :</strong>
                @if($offre->contrat === 'CDI')
                    <span class="badge badge-cdi">CDI</span>
                @else
                    <span class="badge badge-cdd">CDD</span>
                @endif
            </p>
            <p class="fs-5 mb-1">⏳ <strong>Durée :</strong> {{ $offre->duree }}</p>
            <p class="fs-5 mb-0">📅 <strong>Date :</strong> {{ $offre->date }}</p>
        </div>

        <div class="card-footer bg-white text-center">
    <a href="{{ route('offres.index') }}" class="btn" 
       style="background-color: #000; color: #fff; font-weight: 600; border-radius: 12px; padding: 10px 25px; text-decoration: none; display: inline-block; text-align: center;">
       ⬅️ Retour aux offres
    </a>
</div>


    {{-- Formulaire pour postuler --}}
    <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
        <h5 class="text-success fw-bold mb-3">Postuler à cette offre</h5
        style="color:#000000;">
        <form action="{{ route('offres.postuler', $offre->id) }}" method="POST" class="d-flex align-items-center gap-2 flex-wrap">
    @csrf
    <select name="candidat_id" class="form-select w-auto flex-grow-1" required>
        <option value="">-- Sélectionner un candidat --</option>
        @foreach($candidats as $candidat)
            <option value="{{ $candidat->id }}">{{ $candidat->prenom }} {{ $candidat->nom }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn" 
        style="background-color: #000; color: #fff; font-weight: 600; border-radius: 12px; padding: 10px 25px;">
        ✅ Postuler
    </button>
</form>

    </div>

    {{-- Liste des candidats ayant postulé --}}
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h5 class="text-primary fw-bold mb-3">👥 Candidats ayant postulé</h5>

        @if($offre->candidats->count() > 0)
            <ul class="list-group list-group-flush">
                @foreach($offre->candidats as $candidat)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <strong>{{ $candidat->prenom }} {{ $candidat->nom }}</strong> <br>
                            📧 {{ $candidat->email }} | 📞 {{ $candidat->telephone }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted mb-0">Aucun candidat n’a encore postulé à cette offre.</p>
        @endif
    </div>

</div>
@endsection
