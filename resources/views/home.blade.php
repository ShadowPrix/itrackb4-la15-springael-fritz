@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <h2 class="fw-bold">Find, rate and keep track of the movies you love</h2>
        <p class="text-muted mb-4">A small system for managing your movie collection</p>
        <a href="{{ route('movies.index') }}" class="btn btn-primary">Browse Movies</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6 fw-bold">{{ $movieCount }}</div>
                <div class="text-muted">Movies in the collection</div>
            </div></div>
        </div>
        <div class="col-sm-6">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="display-6 fw-bold">{{ $genreCount }}</div>
                <div class="text-muted">Genres</div>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center gap-4">
            <img src="{{ asset('img/me.jpg') }}" alt="" width="96" height="96" class="rounded-circle object-fit-cover">
            <div>
                <h5 class="mb-1">Fritz C. Springael</h5>
                <div class="text-muted small">BSIT · 4th Year · Block 4A</div>
            </div>
        </div>
    </div>
@endsection