<nav class="navbar navbar-expand-lg rounded shadow-sm px-3">

    <!-- BRAND -->
    <a class="navbar-brand fw-bold" href="/home" style="color: #1a1a1a;">
        Book.com
    </a>


    <!-- TOGGLER (biar mobile aman) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="navbarNav">

        <!-- NAV LINK -->
        <ul class="navbar-nav mx-auto text-center">
            <li class="nav-item">
                <a class="nav-link" href="/home" style="color: #1a1a1a;">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/home/allbooks" style="color: #1a1a1a;">Book Type</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/home/history" style="color: #1a1a1a;">My Transaction</a>
            </li>
        </ul>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST" class="d-flex">
            @csrf
            <button type="submit" class="btn"
                    style="background-color: #1a1a1a; color: white;">
                Logout
            </button>
        </form>

    </div>
</nav>