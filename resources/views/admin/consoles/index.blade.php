@extends('layouts.app')

@section('title', 'Console')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-pc-display me-2"></i>Console</h1>
    <a href="{{ route('admin.consoles.create') }}" class="btn btn-warning text-dark fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Nuova console
    </a>
</div>

<div class="card shadow-sm border-0">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Brand</th>
                <th class="text-center">Giochi</th>
                <th class="text-end">Azioni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($consoles as $console)
                <tr>
                    <td>{{ $console->id }}</td>
                    <td class="fw-semibold">{{ $console->name }}</td>
                    <td><span class="badge bg-secondary">{{ $console->brand->name }}</span></td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">{{ $console->games_count }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.consoles.edit', $console) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.consoles.destroy', $console) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Eliminare la console?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nessuna console presente.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $consoles->links() }}
</div>
@endsection
