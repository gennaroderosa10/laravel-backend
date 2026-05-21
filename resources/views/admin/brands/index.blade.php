@extends('layouts.app')

@section('title', 'Brand')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-tag me-2"></i>Brand</h1>
    <a href="{{ route('admin.brands.create') }}" class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Nuovo brand
    </a>
</div>

<div class="card shadow-sm border-0">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th class="text-center">Console</th>
                <th class="text-end">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td class="fw-semibold">{{ $brand->name }}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">{{ $brand->consoles_count }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Eliminare il brand?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Nessun brand presente.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $brands->links() }}
</div>
@endsection
