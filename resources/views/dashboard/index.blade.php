<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body style="background-color: #f5f5f5;">

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- SIDEBAR -->
        <div class="col-auto p-0"
             style="width: 260px; background-color: #6B5D54; color: #1a1a1a;">

            @include('layouts.sidebar')

        </div>

        <!-- CONTENT -->
        <div class="col p-4">

            <div class="rounded shadow-sm p-4"
                 style="background-color: white;">

                @yield('content')

            </div>

        </div>

    </div>
</div>

<!-- Bootstrap JS (buat dropdown/sidebar kalau nanti dipakai) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>