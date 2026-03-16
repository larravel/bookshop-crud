@extends('layouts.app')

@section('content')
    <h1>Books</h1>

    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Title</th><th>Author</th><th>Price</th><th>Published</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author }}</td>
                    <td>{{ number_format($book->price, 2) }}</td>
                    <td>{{ $book->published_at?->format('Y-m-d') ?? '-' }}</td>
                    <td>
                        <a class="btn btn-sm btn-secondary" href="{{ route('books.edit', $book) }}">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this book?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No books found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $books->links() }}
@endsection
