@extends('layouts.app')

@section('title', 'Modifica Gioco')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-pencil-square me-2"></i>Modifica gioco
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.games._form')

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.games.show', $game) }}" class="btn btn-outline-secondary">Annulla</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-check-circle me-1"></i> Aggiorna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
