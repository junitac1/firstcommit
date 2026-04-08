<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: url('/img/books_bg.jpg') center/cover no-repeat;">

    <div class="d-flex justify-content-center align-items-center vh-100">

        <div class="card shadow p-4"
            style="width: 380px; background-color: #6B5D54; color: #1a1a1a; border-radius: 12px;">

            <div class="text-center mb-3">
                <h4 class="fw-bold">Create Account</h4>
                <small>Create an account to access library services</small>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li style="font-size: 14px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                <input type="text" name="tlp" class="form-control mb-3" placeholder="Phone Number" required>

                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                <input type="password" name="password_confirmation"
                    class="form-control mb-3" placeholder="Confirm Password" required>

                <button type="submit" class="btn w-100"
                    style="background-color: #1a1a1a; color: white;">
                    Register
                </button>
            </form>

            <p class="text-center mt-3 mb-0">
                <small>
                    Already have an account?
                    <a href="/login" style="color: #1a1a1a; font-weight: 500;">
                        Login
                    </a>
                </small>
            </p>

        </div>

    </div>

</body>

</html>