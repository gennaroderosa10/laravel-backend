@extends('layouts.app')

@section('title', 'Nuovo Gioco')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-plus-circle me-2"></i>Aggiungi un gioco alla tua collezione
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @include('admin.games._form')

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.games.index') }}" class="btn btn-outline-secondary">Annulla</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="bi bi-check-circle me-1"></i> Salva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
