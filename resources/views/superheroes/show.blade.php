@extends('layout')

@section('content')
    <h2>{{ $superhero->hero_name }}</h2>

    <p><strong>Real Name:</strong> {{ $superhero->real_name }}</p>

    <p>
        <strong>Photo:</strong><br>
        <img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}" width="200">
    </p>

    <p><strong>Additional Info:</strong></p>
    <p>{{ $superhero->info }}</p>

    <a href="{{ route('superheroes.edit', $superhero) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('superheroes.destroy', $superhero) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Back to list</a>
@endsection
