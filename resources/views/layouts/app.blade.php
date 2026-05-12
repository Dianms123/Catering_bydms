<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CateringKu</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow py-3">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold fs-3" href="/">
            CateringKu
        </a>

        <!-- Button Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- Menu Kiri -->
            <ul class="navbar-nav ms-4">

                <li class="nav-item">
                    <a class="nav-link active me-3 fs-6" href="/">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link me-3 fs-6" href="/menu">
                         Menu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link me-3 fs-6" href="/tentang">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fs-6" href="/kontak">
                        Kontak
                    </a>
                </li>

            </ul>

            <!-- Login Kanan -->
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="/login"
                     class="btn btn-warning rounded-pill px-4 fw-semibold">
                     Login
                </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- Content -->
@yield('content')

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">
        © 2026 CateringKu - Website Catering Laravel
    </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>