@extends('layouts.app')

@section('title', 'Modifica Console')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">Modifica console</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.consoles.update', $console) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nome</label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $console->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="brand_id" class="form-label fw-semibold">Brand</label>
                        <select id="brand_id" name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                            <option value="">Seleziona brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $console->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.consoles.index') }}" class="btn btn-outline-secondary">Annulla</a>
                        <button type="submit" class="btn btn-warning text-dark fw-bold">Aggiorna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
