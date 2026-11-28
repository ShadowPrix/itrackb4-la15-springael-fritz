@extends('layouts.app')

@section('title', 'My Movie List')

@section('content')
    <div class="card">
        <div class="card-body">
            @can('create', App\Models\Movie::class)
                <a href="{{ route('movies.create') }}" class="btn btn-success mb-3">Add New Movie</a>
            @endcan

            @cannot('create', App\Models\Movie::class)
                <p class="text-muted small">You are viewing this list in read-only mode.</p>
            @endcannot

            <form method="GET" action="{{ route('movies.index') }}" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search title"
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="genre_id" class="form-select">
                        <option value="">All genres</option>
                        @foreach ($genres as $genre)
                            <option value="{{ $genre->id }}" @selected(request('genre_id') == $genre->id)>{{ $genre->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="is_available" class="form-select">
                        <option value="">Any</option>
                        <option value="1" @selected(request('is_available') === '1')>Available</option>
                        <option value="0" @selected(request('is_available') === '0')>Not available</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="title" @selected($sort === 'title')>Sort: Title</option>
                        <option value="rating" @selected($sort === 'rating')>Sort: Rating</option>
                        <option value="year" @selected($sort === 'year')>Sort: Year</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary">Apply</button>
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>

            <table class="table table-bordered table-striped" border="1" cellpadding="5" cellspacing="8">
                <tr>
                    <th>No.</th>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Rating</th>
                    <th>Year</th>
                    @canany(['update', 'delete'], $movies->first())
                        <th>Actions</th>
                    @endcanany
                </tr>

                @foreach ($movies as $movie)
                    <tr>
                        <td>{{ $movies->firstItem() + $loop->index }}</td>
                        <td><a href="{{ route('movies.show', $movie['id']) }}">{{ $movie['title'] }}</a></td>
                        <td>{{ $movie->genre->name }}</td>
                        <td>{{ $movie['rating'] }}</td>
                        <td>{{ $movie['year'] }}</td>

                        @canany(['update', 'delete'], $movie)
                            <td>
                                <div class="d-flex gap-2">
                                    @can('update', $movie)
                                        <a href="{{ route('movies.edit', $movie) }}" class="btn btn-sm btn-warning">Edit</a>
                                    @endcan

                                    @can('delete', $movie)
                                        <form action="{{ route('movies.destroy', $movie) }}" method="POST"
                                            onsubmit="return confirm('Delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-white"
                                                style="background-color:#dc3545;">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endcanany
                    </tr>
                @endforeach
            </table>

            {{ $movies->links() }}
        </div>
    </div>
@endsection