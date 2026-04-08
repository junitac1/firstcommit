@extends('user.index')

@section('title', 'All Books')

@section('content')

<div class="container-fluid py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="fw-bold" style="color: #6B5D54">Our Collection</h2>
        <small class="text-muted">Browse your favorite books</small>
    </div>

    <!-- SEARCH + FILTER -->
    <form method="GET" action="{{ route('home.allbooks') }}" class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                   placeholder="Search books..." value="{{ request('search') }}">
        </div>

        <div class="col-md-4">
            <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ request('category') == $c->id ? 'selected' : '' }}>
                        {{ $c->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn w-100" style="background:#1a1a1a;color:white;">
                Search
            </button>
        </div>

    </form>

    <!-- BOOKS GRID -->
    <div class="row g-4">

        @forelse($books as $book)
        <div class="col-md-3">

            <div class="card h-100 shadow-sm">

                <img src="{{ $book->book_cover ? asset('storage/'.$book->book_cover) : asset('img/book-default.png') }}"
                     class="card-img-top"
                     style="height:220px; object-fit:cover;">

                <div class="card-body d-flex flex-column">

                    <h6 class="fw-bold">{{ $book->title }}</h6>
                    <small class="text-muted mb-2">{{ $book->author }}</small>

                    <small>
                        <i class="fa-solid fa-tag"></i>
                        {{ $book->category?->category_name ?? '-' }}
                    </small>

                    <small>
                        <i class="fa-solid fa-book"></i>
                        {{ $book->stock }} left
                    </small>

                    <span class="badge mt-2 {{ $book->book_status == 'available' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $book->book_status }}
                    </span>

                    <a href="/books/{{ $book->id }}/detail"
                       class="btn btn-dark mt-2 btn-sm">
                        View
                    </a>

                </div>

            </div>

        </div>
        @empty

        <div class="col-12 text-center text-muted">
            <i class="fa-solid fa-book fa-2x mb-2"></i>
            <p>No books found</p>
        </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $books->links() }}
    </div>

</div>

@endsection