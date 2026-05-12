@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="vh-100 d-flex align-items-center text-white"
style="
background:
linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');
background-size: cover;
background-position: center;
">

    <div class="container text-center">

        <h1 class="fw-bold display-3">
            Catering Enak & Sehat
        </h1>

        <p class="fs-4 mt-3">
            Solusi makanan terbaik untuk acara keluarga,
            kantor, ulang tahun, dan wedding.
        </p>

        <a href="#"
           class="btn btn-warning btn-lg rounded-pill px-5 mt-3">
            Pesan Sekarang
        </a>

    </div>

</section>

<!-- Menu -->
<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Menu Favorit
            </h2>

            <p>
                Pilihan menu catering terbaik kami
            </p>

        </div>

        <div class="row">

            <!-- Card 1 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1604908176997-431f8e7c4b4b"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="fw-bold">
                            Nasi Box Ayam Bakar
                        </h5>

                        <p>
                            Paket lengkap ayam bakar,
                            nasi, sambal dan lalapan.
                        </p>

                        <button class="btn btn-dark w-100">
                            Pesan
                        </button>

                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="fw-bold">
                            Salad Sehat
                        </h5>

                        <p>
                            Menu sehat dengan sayuran segar
                            dan dressing spesial.
                        </p>

                        <button class="btn btn-dark w-100">
                            Pesan
                        </button>

                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="fw-bold">
                            Paket Prasmanan
                        </h5>

                        <p>
                            Cocok untuk acara kantor,
                            gathering dan wedding.
                        </p>

                        <button class="btn btn-dark w-100">
                            Pesan
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

@endsection