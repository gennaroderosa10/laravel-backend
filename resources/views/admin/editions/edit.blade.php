@extends('layouts.app')

@section('title', 'Modifica Edizione')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">Modifica edizione</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.editions.update', $edition) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nome</label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $edition->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.editions.index') }}" class="btn btn-outline-secondary">Annulla</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">Aggiorna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
