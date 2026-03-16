@extends('layouts.app')

@section('content')
    <h1>{{ $book->title }}</h1>

    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Price:</strong> {{ number_format($book->price, 2) }}</p>
    <p><strong>Published:</strong> {{ $book->published_at?->format('Y-m-d') ?? '-' }}</p>
    <p>{{ $book->description }}</p>

    <a class="btn btn-secondary" href="{{ route('books.index') }}">Back</a>
@endsection
