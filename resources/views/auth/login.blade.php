<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: url('/img/books_bg.jpg') center/cover no-repeat;">

    <div class="d-flex justify-content-center align-items-center vh-100">
        
        <div class="card shadow p-4" 
             style="width: 350px; background-color: #6B5D54; color: #1a1a1a; border-radius: 12px;">
            
            <div class="text-center mb-3">
                <h4 class="fw-bold">Welcome Back</h4>
                <small>Sign in to your account</small>
            </div>

            <form method="POST" action="/login">
                @csrf

                <input type="email" name="email" 
                       class="form-control mb-3" 
                       placeholder="Email" required>

                <input type="password" name="password" 
                       class="form-control mb-3" 
                       placeholder="Password" required>

                <button type="submit" 
                        class="btn w-100"
                        style="background-color: #1a1a1a; color: white;">
                    Login
                </button>
            </form>

            <p class="text-center mt-3 mb-0">
                <small>
                    Don't have an account? 
                    <a href="/register" style="color: #1a1a1a; font-weight: 500;">
                        Register
                    </a>
                </small>
            </p>

        </div>

    </div>

</body>
</html>