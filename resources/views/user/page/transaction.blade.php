@extends('user.index')

@section('title', 'Borrow Book')

@section('content')

<div class="container-fluid py-4">

    <!-- BACK -->
    <a href="{{ route('books.detail', $book->id) }}" class="btn btn-secondary mb-3">
        ← Back
    </a>

    <div class="row g-4">

        <!-- LEFT: BOOK PREVIEW -->
        <div class="col-md-4">
            <div class="card shadow-sm">

                <img src="{{ $book->book_cover ? asset('storage/'.$book->book_cover) : asset('img/book-default.png') }}"
                     class="card-img-top"
                     style="height:250px; object-fit:cover;">

                <div class="card-body">
                    <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                    <small class="text-muted">by {{ $book->author }}</small>

                    <div class="mt-2">
                        <small>
                            <i class="fa-solid fa-barcode"></i> {{ $book->book_code }}
                        </small><br>

                        <small>
                            <i class="fa-solid fa-tag"></i>
                            {{ $book->category?->category_name ?? '-' }}
                        </small>
                    </div>

                </div>
            </div>
        </div>

        <!-- RIGHT: FORM -->
        <div class="col-md-8">

            <div class="card shadow-sm p-3">

                <h5 class="fw-bold mb-3">Borrow Book</h5>

                <form action="{{ route('books.store', $book->id) }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" class="form-control"
                                   value="{{ auth()->user()->name }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="text" class="form-control"
                                   value="{{ auth()->user()->email }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label>Book</label>
                            <input type="text" class="form-control"
                                   value="{{ $book->title }} ({{ $book->book_code }})" readonly>
                        </div>

                        <div class="col-md-6">
                            <label>Borrow Date</label>
                            <input type="text" class="form-control"
                                   value="{{ now()->format('d M Y') }}" readonly>
                        </div>

                        <div class="col-12">
                            <label>Return Date</label>
                            <input type="date" name="deadline"
                                   class="form-control"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required>
                        </div>

                    </div>

                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('books.detail', $book->id) }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button class="btn btn-dark">
                            Confirm Borrow
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection