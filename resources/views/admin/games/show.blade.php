@extends('layouts.app')

@section('title', $game->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0">
            <div class="row g-0">
                <div class="col-md-5">
                    @if($game->photo_url)
                        <img src="{{ $game->photo_url }}" alt="{{ $game->title }}"
                             class="img-fluid rounded-start w-100 h-100" style="object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100" style="min-height: 350px;">
                            <i class="bi bi-image" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-3">{{ $game->title }}</h2>

                        <table class="table table-sm">
                            <tbody>
                                <tr>
                                    <th class="text-muted" style="width: 40%;">Console</th>
                                    <td>{{ $game->console->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Brand</th>
                                    <td>{{ $game->console->brand->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Edizione</th>
                                    <td>{{ $game->edition->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Lingua</th>
                                    <td>{{ $game->language }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Completo</th>
                                    <td>
                                        @if($game->is_complete)
                                            <span class="badge bg-success">Sì</span>
                                        @else
                                            <span class="badge bg-warning text-dark">No</span>
                                        @endif
                                    </td>
                                </tr>
                                @if(!$game->is_complete && $game->missing_parts)
                                    <tr>
                                        <th class="text-muted">Manca</th>
                                        <td>{{ $game->missing_parts }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th class="text-muted">Aggiunto</th>
                                    <td>{{ $game->created_at->format('d/m/Y') }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-warning text-dark fw-bold">
                                <i class="bi bi-pencil"></i> Modifica
                            </a>
                            <form action="{{ route('admin.games.destroy', $game) }}" method="POST"
                                  onsubmit="return confirm('Eliminare il gioco?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i> Elimina
                                </button>
                            </form>
                            <a href="{{ route('admin.games.index') }}" class="btn btn-outline-secondary ms-auto">
                                <i class="bi bi-arrow-left"></i> Torna alla lista
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
