@extends('dashboard.index')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Edit Book</h4>
</div>

<form action="{{ route('books.update',$book->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row g-3">

    <div class="col-md-6">
        <input type="text" name="title" class="form-control"
               value="{{ $book->title }}">
    </div>

    <div class="col-md-6">
        <input type="text" name="author" class="form-control"
               value="{{ $book->author }}">
    </div>

    <div class="col-md-6">
        <input type="text" name="book_code" class="form-control"
               value="{{ $book->book_code }}">
    </div>

    <div class="col-md-6">
        <select name="category_id" class="form-select">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}"
                    {{ $book->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->category_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <input type="number" name="stock" class="form-control"
               value="{{ $book->stock }}">
    </div>

    <div class="col-12">
        <textarea name="synopsis" class="form-control">{{ $book->synopsis }}</textarea>
    </div>

    <div class="col-12">
        <img src="{{ $book->book_cover ? asset('storage/'.$book->book_cover) : asset('img/book-default.png') }}"
             style="width:80px" class="mb-2">
        <input type="file" name="book_cover" class="form-control">
    </div>

</div>

<div class="mt-3">
    <a href="/books" class="btn btn-secondary">Cancel</a>
    <button class="btn" style="background:#1a1a1a;color:white;">Update</button>
</div>

</form>

@endsection