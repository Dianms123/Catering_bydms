@extends('layouts.app')

@section('content')

<!-- Header -->
<section class="bg-dark text-white text-center py-5"
style="margin-top:80px;">

    <div class="container">

        <h1 class="fw-bold display-5">
            Kontak Kami
        </h1>

        <p class="mt-3 fs-5">
            Hubungi kami untuk pemesanan catering
        </p>

    </div>

</section>

<!-- Kontak -->
<section class="py-5">

    <div class="container">

        <div class="row">

            <!-- Informasi -->
            <div class="col-md-5 mb-4">

                <div class="card shadow border-0 p-4 h-100">

                    <h3 class="fw-bold mb-4">
                        Informasi Kontak
                    </h3>

                    <p class="fs-5">
                        📍 Jl. Catering No. 10, Indonesia
                    </p>

                    <p class="fs-5">
                        📞 0812-3456-7890
                    </p>

                    <p class="fs-5">
                        ✉ cateringku@gmail.com
                    </p>

                    <p class="fs-5">
                        🕒 Senin - Sabtu
                        <br>
                        08:00 - 20:00
                    </p>

                </div>

            </div>

            <!-- Form -->
            <div class="col-md-7">

                <div class="card shadow border-0 p-4">

                    <h3 class="fw-bold mb-4">
                        Kirim Pesan
                    </h3>

                    <form>

                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama
                            </label>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Masukkan nama">

                        </div>

                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control"
                                   placeholder="Masukkan email">

                        </div>

                        <!-- Pesan -->
                        <div class="mb-3">

                            <label class="form-label">
                                Pesan
                            </label>

                            <textarea
                            class="form-control"
                            rows="5"
                            placeholder="Tulis pesan"></textarea>

                        </div>

                        <!-- Button -->
                        <button class="btn btn-warning px-4">
                            Kirim Pesan
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection