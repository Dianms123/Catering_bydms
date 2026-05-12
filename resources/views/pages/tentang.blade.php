@extends('layouts.app')

@section('content')

<!-- Header -->
<section class="bg-dark text-white text-center py-5"
style="margin-top:80px;">

    <div class="container">

        <h1 class="fw-bold display-5">
            Tentang Kami
        </h1>

        <p class="mt-3 fs-5">
            Catering terbaik untuk acara spesial Anda
        </p>

    </div>

</section>

<!-- Tentang -->
<section class="py-5">

    <div class="container">

        <div class="row align-items-center">

            <!-- Gambar -->
            <div class="col-md-6 mb-4">

                <img
                src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5"
                class="img-fluid rounded shadow">

            </div>

            <!-- Text -->
            <div class="col-md-6">

                <h2 class="fw-bold mb-4">
                    CateringKu
                </h2>

                <p class="fs-5">
                    CateringKu adalah layanan catering profesional
                    yang menyediakan makanan berkualitas,
                    sehat, dan lezat untuk berbagai acara.
                </p>

                <p class="fs-5">
                    Kami melayani acara kantor,
                    ulang tahun, wedding,
                    gathering, dan berbagai event lainnya.
                </p>

                <p class="fs-5">
                    Dengan bahan pilihan dan chef berpengalaman,
                    kami selalu menjaga kualitas rasa
                    dan pelayanan terbaik.
                </p>

                <a href="#"
                   class="btn btn-warning px-4 py-2 mt-3">
                    Hubungi Kami
                </a>

            </div>

        </div>

    </div>

</section>

<!-- Keunggulan -->
<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Kenapa Memilih Kami?
            </h2>

        </div>

        <div class="row">

            <!-- 1 -->
            <div class="col-md-4 mb-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <h3>
                        🍱
                    </h3>

                    <h4 class="fw-bold mt-3">
                        Menu Berkualitas
                    </h4>

                    <p>
                        Menggunakan bahan segar dan berkualitas tinggi.
                    </p>

                </div>

            </div>

            <!-- 2 -->
            <div class="col-md-4 mb-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <h3>
                        🚚
                    </h3>

                    <h4 class="fw-bold mt-3">
                        Pengiriman Cepat
                    </h4>

                    <p>
                        Tepat waktu dan siap melayani area kota Anda.
                    </p>

                </div>

            </div>

            <!-- 3 -->
            <div class="col-md-4 mb-4">

                <div class="card border-0 shadow h-100 text-center p-4">

                    <h3>
                        ⭐
                    </h3>

                    <h4 class="fw-bold mt-3">
                        Pelayanan Terbaik
                    </h4>

                    <p>
                        Kepuasan pelanggan adalah prioritas utama kami.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection