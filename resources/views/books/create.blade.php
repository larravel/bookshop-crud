@extends('layouts.app')

@section('content')
    <h1>Add Book</h1>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title" value="{{ old('title') }}">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <input type="text" name="author" class="form-control" placeholder="Author" value="{{ old('author') }}">
            @error('author') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Description">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <input type="text" name="price" class="form-control" placeholder="Price" value="{{ old('price') }}">
            @error('price') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}">
        </div>

        <button class="btn btn-success">Save</button>
        <a href="{{ route('books.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection
