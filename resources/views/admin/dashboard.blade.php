@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Dashboard</h1>
    <a href="{{ route('admin.games.create') }}" class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Aggiungi gioco
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Giochi</div>
                <div class="display-6 fw-bold">{{ $totalGames }}</div>
                <i class="bi bi-joystick text-warning fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Console</div>
                <div class="display-6 fw-bold">{{ $totalConsoles }}</div>
                <i class="bi bi-pc-display text-primary fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Brand</div>
                <div class="display-6 fw-bold">{{ $totalBrands }}</div>
                <i class="bi bi-tag text-success fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Edizioni</div>
                <div class="display-6 fw-bold">{{ $totalEditions }}</div>
                <i class="bi bi-stars text-danger fs-4"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white fw-bold">
        <i class="bi bi-clock-history me-2"></i>Ultimi giochi aggiunti
    </div>
    <ul class="list-group list-group-flush">
        @forelse($latestGames as $game)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('admin.games.show', $game) }}" class="text-decoration-none text-dark fw-semibold">
                        {{ $game->title }}
                    </a>
                    <span class="badge bg-secondary ms-2">{{ $game->console->name }}</span>
                    <span class="badge bg-info text-dark ms-1">{{ $game->edition->name }}</span>
                </div>
                <small class="text-muted">{{ $game->created_at->diffForHumans() }}</small>
            </li>
        @empty
            <li class="list-group-item text-center text-muted py-4">
                Nessun gioco aggiunto ancora.
            </li>
        @endforelse
    </ul>
</div>
@endsection
