@extends('layout')

@section('content')
    <h2>Add Superhero</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="real_name">Real Name</label>
            <input type="text" name="real_name" id="real_name" class="form-control" value="{{ old('real_name') }}" required>
        </div>

        <div class="form-group">
            <label for="hero_name">Hero Name</label>
            <input type="text" name="hero_name" id="hero_name" class="form-control" value="{{ old('hero_name') }}" required>
        </div>

        <div class="form-group">
            <label for="photo_url">Photo URL</label>
            <input type="url" name="photo_url" id="photo_url" class="form-control" value="{{ old('photo_url') }}" required>
        </div>

        <div class="form-group">
            <label for="info">Additional Info</label>
            <textarea name="info" id="info" class="form-control">{{ old('info') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
