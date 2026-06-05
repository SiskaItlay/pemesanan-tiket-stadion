@extends('layouts.app')

@section('title', 'Data Pemesan')

@section('content')

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<section class="min-vh-100 d-flex justify-content-center align-items-center">

    <div class="container-fluid px-5">

        <div class="row">

            <div class="col-12">

                <div class="card shadow-lg border-0 rounded-4 bg-white w-100">

                    <div class="card-body p-100 p-lg-6">

                        <!-- TITLE -->
                        <div class="text-center mb-4">

                            <h1 class="fw-bold">
                                Data Pemesan
                            </h1>

                            <p class="text-muted">
                                Lengkapi data untuk melanjutkan pemesanan tiket
                            </p>

                        </div>

                        <!-- FORM -->
                       <form action="{{ route('booking', ['event_id' => $event_id, 'kategori' => $kategori]) }}" method="POST">
    @csrf 
</form>

                            <!-- NAMA -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>

                                <input type="text"
                                       name="nama"
                                       class="form-control rounded-3"
                                       placeholder="Masukkan nama"
                                       required>

                            </div>

                            <!-- EMAIL -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Email
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control rounded-3"
                                       placeholder="Masukkan email"
                                       required>

                            </div>

                            <!-- NOMOR HP -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Nomor HP
                                </label>

                                <input type="text"
                                       name="phone"
                                       class="form-control rounded-3"
                                       placeholder="08xxxxxxxxxx"
                                       required>

                            </div>

                            <!-- JUMLAH TIKET -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Jumlah Tiket
                                </label>

                                <input type="number"
                                       name="jumlah"
                                       class="form-control rounded-3"
                                       min="1"
                                       value="1"
                                       required>

                            </div>

                            <!-- KATEGORI -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Kategori Tiket
                                </label>

                                <input type="text"
                                       class="form-control rounded-3"
                                       value="{{ $kategori }}"
                                       readonly>

                            </div>

                            <!-- BUTTON -->
                            <button type="submit"
                                    class="btn btn-danger w-100 py-3 rounded-3 fw-bold">

                                Lanjut Booking

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection