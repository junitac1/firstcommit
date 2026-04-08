@extends('user.index')

@section('title', 'Book.com')

@section('content')

<!-- HERO -->
<section class="py-3">
    <div class="row align-items-center">

        <!-- TEXT -->
        <div class="col-md-6 p-4">
            <h1 class="fw-bold mb-3" style="color: #6B5D54">
                Find the book<br>
                you're looking for<br>
                easier to read.
            </h1>

            <p class="mb-4">
                The most appropriate book site to reach books
            </p>

            <div class="d-flex">
                <input type="text" class="form-control me-2"
                       placeholder="Find your favorite book here... Click Search" disabled>

                <a href="/home/allbooks" class="btn"
                   style="background-color:#1a1a1a; color:white;">
                    Search
                </a>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="col-md-6 text-center mt-4 mt-md-0">
            <img src="{{ asset('img/books_bg.jpg') }}"
                 class="img-fluid rounded shadow"
                 style="max-height: 300px; object-fit: cover;">
        </div>

    </div>
</section>

<!-- FEATURE -->
<section class="pb-2">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="p-3 rounded shadow-sm h-100"
                style="background-color: #6B5D54; color:#1a1a1a;">
                <i class="fas fa-book mb-2"></i>
                <h6 class="fw-bold">Why reading books is important ?</h6>
                <small>bcs it can improve your focus and memory</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 rounded shadow-sm h-100"
                 style="background-color: #6B5D54; color:#1a1a1a;">
                <i class="fas fa-brain mb-2"></i>
                <h6 class="fw-bold">Fun Fact</h6>
                <small>Reading can reduce stress by up to 60%</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 rounded shadow-sm h-100"
                 style="background-color: #6B5D54; color:#1a1a1a;">
                <i class="fas fa-lightbulb mb-2"></i>
                <h6 class="fw-bold">Did You Know ?</h6>
                <small>Every book gives you something new to learn</small>
            </div>
        </div>

    </div>
</section>

@endsection