@extends('dashboard.index')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Add Book</h4>
</div>

<form action="/books" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-3">

    <div class="col-md-6">
        <input type="text" name="title" class="form-control" placeholder="Book Title" required>
    </div>

    <div class="col-md-6">
        <input type="text" name="author" class="form-control" placeholder="Author" required>
    </div>

    <div class="col-md-6">
        <input type="text" name="book_code" class="form-control" placeholder="Book Code" required>
    </div>

    <div class="col-md-6">
        <select name="category_id" class="form-select" required>
            <option value="">Category</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}">{{ $c->category_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <input type="number" name="stock" class="form-control" placeholder="Stock">
    </div>

    <div class="col-12">
        <textarea name="synopsis" class="form-control" placeholder="Synopsis"></textarea>
    </div>

    <div class="col-12">
        <input type="file" name="book_cover" class="form-control">
    </div>

</div>

<div class="mt-3">
    <a href="/books" class="btn btn-secondary">Cancel</a>
    <button class="btn" style="background:#1a1a1a;color:white;">Save</button>
</div>

</form>

@endsection