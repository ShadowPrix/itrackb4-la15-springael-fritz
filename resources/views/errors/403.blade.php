@extends('layouts.app')

@section('title', 'Not allowed')

@section('content')
    <h1>403 | Not allowed</h1>
    <p>Sorry, your account is not allowed to do that.</p>
    <a href="{{ route('movies.index') }}" class="btn btn-primary">Back to the list</a>
@endsection