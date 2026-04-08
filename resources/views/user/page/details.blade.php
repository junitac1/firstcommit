@extends('user.index')

@section('title', $book->title . ' - Book Details')

@section('content')

<div class="container-fluid py-4">

    <!-- BACK -->
    <div class="mb-3">
        <a href="{{ route('home.allbooks') }}" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="row">

        <!-- COVER -->
        <div class="col-md-3">
            @if ($book->book_cover)
                <img src="{{ asset('storage/' . $book->book_cover) }}"
                     class="img-fluid rounded shadow-sm"
                     style="max-height:350px; object-fit:cover;">
            @else
                <div class="border rounded d-flex align-items-center justify-content-center"
                     style="height:350px;">
                    <i class="fa fa-book fa-2x text-muted"></i>
                </div>
            @endif

            <!-- STATUS -->
            <div class="mt-2">
                <span class="badge {{ $book->book_status == 'available' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($book->book_status) }}
                </span>
            </div>
        </div>

        <!-- DETAIL -->
        <div class="col-md-9">

            <h4 class="fw-bold">{{ $book->title }}</h4>
            <p class="text-muted mb-2">{{ $book->category->category_name }}</p>

            <hr>

            <!-- INFO -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Author:</strong><br>
                    {{ $book->author }}
                </div>

                <div class="col-md-6">
                    <strong>Stock:</strong><br>
                    {{ $book->stock }}
                </div>

                <div class="col-md-6 mt-2">
                    <strong>Book Code:</strong><br>
                    {{ $book->book_code }}
                </div>

                <div class="col-md-6 mt-2">
                    <strong>Status:</strong><br>
                    <span class="{{ $book->book_status == 'available' ? 'text-success' : 'text-danger' }}">
                        {{ ucfirst($book->book_status) }}
                    </span>
                </div>
            </div>

            <!-- SYNOPSIS -->
            <div class="mb-3">
                <strong>Synopsis:</strong>
                <p class="text-muted mt-1">
                    {{ $book->synopsis ?? 'No synopsis available.' }}
                </p>
            </div>

            <!-- BUTTON -->
            @if ($book->stock > 0)
                <a href="{{ route('books.borrow', $book->id) }}"
                   class="btn"
                   style="background:#1a1a1a;color:white;">
                    Borrow
                </a>
            @else
                <button class="btn btn-secondary" disabled>
                    Not Available
                </button>
            @endif

        </div>

    </div>

</div>

@endsection