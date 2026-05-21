@extends('layouts.app')

@section('title', 'My Collection Dex - Backoffice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 text-center">
        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-5">
                <h1 class="display-5 fw-bold mb-3">
                    <i class="bi bi-controller text-warning"></i> My Collection Dex
                </h1>
                <p class="lead text-muted">
                    Backoffice per la gestione della tua collezione di videogiochi.
                </p>
                <hr class="my-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-dark btn-lg">
                        Vai alla Dashboard <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-dark btn-lg me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg">Registrati</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
