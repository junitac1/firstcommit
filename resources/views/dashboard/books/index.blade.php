@extends('dashboard.index')

@section('content')

<div class="mb-4 d-flex justify-content-between">
    <div>
        <h4 class="fw-bold">Book Management</h4>
        <small class="text-muted">Manage your book collection</small>
    </div>
    <a href="/books/create" class="btn" style="background:#1a1a1a;color:white;">
        <i class="fa-solid fa-plus me-1"></i> Add Book
    </a>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54;">
            <small>Total Books</small>
            <h5>{{ $books->count() }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54;">
            <small>Available</small>
            <h5>{{ $books->where('book_status','available')->count() }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54;">
            <small>Total Stock</small>
            <h5>{{ $books->sum('stock') }}</h5>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">

        <thead class="table-light">
            <tr>
                <th>Book</th>
                <th>Author</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($books as $book)
            <tr>

                <td>
                    <div class="d-flex align-items-center">
                        <img src="{{ $book->book_cover ? asset('storage/'.$book->book_cover) : asset('img/book-default.png') }}"
                             style="width:40px;height:50px;object-fit:cover;" class="me-2">
                        <div>
                            <div>{{ $book->title }}</div>
                            <small class="text-muted">{{ $book->book_code }}</small>
                        </div>
                    </div>
                </td>

                <td>{{ $book->author }}</td>
                <td>{{ $book->category?->category_name ?? '-' }}</td>
                <td>{{ $book->stock }}</td>

                <td>
                    <span class="badge {{ $book->book_status == 'available' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $book->book_status }}
                    </span>
                </td>

                <td>
                    <a href="/books/{{ $book->id }}/edit" class="btn btn-warning btn-sm">
                        <i class="fa-solid fa-pen"></i>
                    </a>

                    <form action="/books/{{ $book->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus buku?')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    No books found
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>
</div>

@endsection