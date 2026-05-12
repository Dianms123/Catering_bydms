@extends('layouts.app')

@section('content')

<!-- Header -->
<section class="bg-dark text-white text-center py-5" style="margin-top:80px;">

    <div class="container">

        <h1 class="fw-bold display-5">
            Menu Catering
        </h1>

        <p class="mt-3 fs-5">
            Pilihan menu terbaik dan favorit pelanggan
        </p>

    </div>

</section>

<!-- Menu Section -->
<section class="py-5">

    <div class="container">

        <div class="row">

            <!-- Menu 1 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1604908176997-431f8e7c4b4b"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h4 class="fw-bold">
                            Nasi Box Ayam Bakar
                        </h4>

                        <p>
                            Paket nasi box lengkap dengan ayam bakar,
                            sambal dan lalapan segar.
                        </p>

                        <h5 class="text-warning fw-bold">
                            Rp 25.000
                        </h5>

                        <button class="btn btn-dark w-100 mt-3">
                            Pesan Sekarang
                        </button>

                    </div>
                </div>

            </div>

            <!-- Menu 2 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h4 class="fw-bold">
                            Salad Sehat
                        </h4>

                        <p>
                            Salad segar dengan sayuran pilihan
                            dan dressing spesial.
                        </p>

                        <h5 class="text-warning fw-bold">
                            Rp 20.000
                        </h5>

                        <button class="btn btn-dark w-100 mt-3">
                            Pesan Sekarang
                        </button>

                    </div>
                </div>

            </div>

            <!-- Menu 3 -->
            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img
                    src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h4 class="fw-bold">
                            Paket Prasmanan
                        </h4>

                        <p>
                            Paket prasmanan lengkap cocok
                            untuk acara besar dan wedding.
                        </p>

                        <h5 class="text-warning fw-bold">
                            Rp 1.500.000
                        </h5>

                        <button class="btn btn-dark w-100 mt-3">
                            Pesan Sekarang
                        </button>

                    </div>
                </div>

            </div>

        </div>

    </div>

</section>

@endsection