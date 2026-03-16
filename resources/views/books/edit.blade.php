@extends('layouts.app')

@section('content')
    <h1>Edit Book</h1>

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}">
        </div>

        <div class="mb-3">
            <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="mb-3">
            <input type="text" name="price" class="form-control" value="{{ old('price', $book->price) }}">
        </div>

        <div class="mb-3">
            <input type="date" name="published_at" class="form-control" value="{{ old('published_at', $book->published_at?->format('Y-m-d')) }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection
