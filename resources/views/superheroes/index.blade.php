@extends('layout')

@section('content')
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary mb-3">Add Superhero</a>

    @if($superheroes->isEmpty())
        <p>No superheroes registered.</p>
    @else
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Hero Name</th>
                <th>Real Name</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($superheroes as $superhero)
                <tr>
                    <td>{{ $superhero->id }}</td>
                    <td>{{ $superhero->hero_name }}</td>
                    <td>{{ $superhero->real_name }}</td>
                    <td>
                        <img src="{{ $superhero->photo_url }}" alt="{{ $superhero->hero_name }}" width="80">
                    </td>
                    <td>
                        <a href="{{ route('superheroes.show', $superhero) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('superheroes.edit', $superhero) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('superheroes.destroy', $superhero) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
