<div class="d-flex flex-column p-4 vh-100"
     style="width: 240px; background-color: #6B5D54; color: #1a1a1a;">

    <!-- BRAND -->
    <div class="d-flex align-items-center mb-4">
        <i class="fa-solid fa-book-open me-3 fa-xl"></i>
        <h3 class="mb-0 fw-bold">Book.com</h3>
    </div>

    <!-- MENU -->
    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item mb-2">
            <a href="/dashboard"
               class="nav-link {{ request()->is('dashboard') ? 'active text-white bg-dark' : 'text-dark' }}">
                <i class="fa-solid fa-home me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="/books"
               class="nav-link {{ request()->is('books*') ? 'active text-white bg-dark' : 'text-dark' }}">
                <i class="fa-solid fa-book me-2"></i>
                Books
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="/categories"
               class="nav-link {{ request()->is('categories') ? 'active text-white bg-dark' : 'text-dark' }}">
                <i class="fa-solid fa-layer-group me-2"></i>
                Categories
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="/transaction"
               class="nav-link {{ request()->is('transaction*') ? 'active text-white bg-dark' : 'text-dark' }}">
                <i class="fa-solid fa-arrow-right-arrow-left me-2"></i>
                Transactions
            </a>
        </li>

    </ul>

    <!-- LOGOUT -->
    <div class="mt-auto">
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn w-100"
                    style="background-color: #1a1a1a; color: white;">
                <i class="fa-solid fa-right-from-bracket me-2"></i>
                Logout
            </button>
        </form>
    </div>

</div>