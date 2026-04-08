@extends('dashboard.index')

@section('title', 'Dashboard')

@section('content')

<!-- HEADER -->
<div class="mb-4">
    <h4 class="fw-bold">Category Management</h4>
    <p class="text-muted mb-0">Manage book categories</p>
</div>

<!-- STATS -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color:#6B5D54; color:#1a1a1a;">
            <i class="fa-solid fa-layer-group me-3 fa-lg"></i>
            <div>
                <small>Total Categories</small>
                <h5 class="mb-0">{{ $categories->count() }}</h5>
            </div>
        </div>
    </div>
</div>

<!-- CONTENT -->
<div class="row g-4">

    <!-- FORM -->
    <div class="col-md-4">
        <div class="p-3 rounded shadow-sm">
            <h6 class="fw-bold">Add New Category</h6>
            <small class="text-muted">Create a new book category</small>

            <form action="/category" method="POST" class="mt-3">
                @csrf

                <input type="text" name="category_name"
                       class="form-control mb-3"
                       placeholder="e.g. Fiction, History, Science"
                       value="{{ old('category_name') }}" required>

                <button class="btn w-100"
                        style="background:#1a1a1a; color:white;">
                    <i class="fa-solid fa-plus me-1"></i>
                    Save
                </button>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="col-md-8">
        <div class="p-3 rounded shadow-sm">

            <h6 class="fw-bold">All Categories</h6>
            <small class="text-muted">List of book categories</small>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th>Category Name</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $index => $kate)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $kate->category_name }}</td>

                            <td>
                                <form action="/category/{{ $kate->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this category?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                <i class="fa-solid fa-layer-group me-2"></i>
                                No categories yet
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection