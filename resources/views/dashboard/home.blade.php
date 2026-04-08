@extends('dashboard.index')

@section('content')

<!-- HEADER -->
<div class="mb-4">
    <h3 class="fw-bold">Dashboard</h3>
    <p class="text-muted mb-0">Welcome back!</p>
</div>

<!-- STATS -->
<div class="row g-4">

    <!-- USERS -->
    <div class="col-md-3">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color: #6B5D54; color:#1a1a1a;">
            
            <i class="fa-solid fa-users me-3"></i>

            <div>
                <h5 class="mb-0">{{ $totalUser }}</h5>
                <small>Total Users</small>
            </div>
        </div>
    </div>

    <!-- BOOKS -->
    <div class="col-md-3">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color: #6B5D54; color:#1a1a1a;">
            
            <i class="fa-solid fa-book me-3"></i>

            <div>
                <h5 class="mb-0">{{ $totalBook }}</h5>
                <small>Total Books</small>
            </div>
        </div>
    </div>

    <!-- BORROWED -->
    <div class="col-md-3">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color: #6B5D54; color:#1a1a1a;">
            
            <i class="fa-solid fa-book-open me-3"></i>

            <div>
                <h5 class="mb-0">{{ $borrowedBook }}</h5>
                <small>Books Borrowed</small>
            </div>
        </div>
    </div>

    <!-- STOCK -->
    <div class="col-md-3">
        <div class="p-3 rounded shadow-sm d-flex align-items-center"
             style="background-color: #6B5D54; color:#1a1a1a;">
            
            <i class="fa-solid fa-boxes-stacked me-3"></i>

            <div>
                <h5 class="mb-0">{{ $totalStock }}</h5>
                <small>Total Book Stock</small>
            </div>
        </div>
    </div>

</div>

@endsection