@extends('layouts.app')

@section('title', 'Giochi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-joystick me-2"></i>Giochi</h1>
    <a href="{{ route('admin.games.create') }}" class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Aggiungi gioco
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.games.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted">Brand</label>
                <select name="brand_id" class="form-select">
                    <option value="">Tutti</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">Console</label>
                <select name="console_id" class="form-select">
                    <option value="">Tutte</option>
                    @foreach($consoles as $console)
                        <option value="{{ $console->id }}" {{ request('console_id') == $console->id ? 'selected' : '' }}>
                            {{ $console->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted">Edizione</label>
                <select name="edition_id" class="form-select">
                    <option value="">Tutte</option>
                    @foreach($editions as $edition)
                        <option value="{{ $edition->id }}" {{ request('edition_id') == $edition->id ? 'selected' : '' }}>
                            {{ $edition->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-dark flex-grow-1" type="submit">
                    <i class="bi bi-funnel"></i> Filtra
                </button>
                <a href="{{ route('admin.games.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($games as $game)
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                @if($game->photo_url)
                    <img src="{{ $game->photo_url }}" class="card-img-top" alt="{{ $game->title }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $game->title }}</h5>
                    <div class="mb-2">
                        <span class="badge bg-dark">{{ $game->console->name }}</span>
                        <span class="badge bg-info text-dark">{{ $game->edition->name }}</span>
                        <span class="badge bg-secondary">{{ $game->language }}</span>
                    </div>
                    <p class="small text-muted mb-2">
                        @if($game->is_complete)
                            <i class="bi bi-check-circle-fill text-success"></i> Completo
                        @else
                            <i class="bi bi-exclamation-circle-fill text-warning"></i> Manca: {{ $game->missing_parts }}
                        @endif
                    </p>
                </div>
                <div class="card-footer bg-white border-top-0 d-flex gap-2">
                    <a href="{{ route('admin.games.show', $game) }}" class="btn btn-sm btn-outline-dark flex-grow-1">
                        <i class="bi bi-eye"></i> Dettagli
                    </a>
                    <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.games.destroy', $game) }}" method="POST" onsubmit="return confirm('Eliminare il gioco?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                Nessun gioco trovato.
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $games->links() }}
</div>
@endsection
