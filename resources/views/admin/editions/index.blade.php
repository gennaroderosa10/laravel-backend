@extends('layouts.app')

@section('title', 'Edizioni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-stars me-2"></i>Edizioni</h1>
    <a href="{{ route('admin.editions.create') }}" class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Nuova edizione
    </a>
</div>

<div class="card shadow-sm border-0">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th class="text-center">Giochi</th>
                <th class="text-end">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($editions as $edition)
                <tr>
                    <td>{{ $edition->id }}</td>
                    <td class="fw-semibold">{{ $edition->name }}</td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">{{ $edition->games_count }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.editions.edit', $edition) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.editions.destroy', $edition) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Eliminare l\'edizione?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Nessuna edizione presente.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $editions->links() }}
</div>
@endsection
