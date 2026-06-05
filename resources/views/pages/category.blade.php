@extends('layouts.app')

@section('title', 'Category Tiket')

@section('content')

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<section class="py-5 bg-light min-vh-100">

    <div class="container">

        <!-- Judul -->
        <div class="text-center mb-5">
            <p class="text-muted">
                Silakan pilih kategori tiket sesuai dengan keinginan Anda
            </p>
        </div>

        <!-- Card Tiket -->
       <div class="row g-4 justify-content-center">

    @php
        $tickets = [
            ['nama' => 'TIMUR', 'harga' => '75.000', 'warna' => 'outline-dark'],
            ['nama' => 'SELATAN', 'harga' => '75.000', 'warna' => 'outline-dark'],
            ['nama' => 'UTARA', 'harga' => '75.000', 'warna' => 'outline-dark'],
            ['nama' => 'KATEGORI 1 UTARA', 'harga' => '135.000', 'warna' => 'outline-dark'],
            ['nama' => 'KATEGORI 1 SELATAN', 'harga' => '135.000', 'warna' => 'outline-dark'],
            ['nama' => 'VIP', 'harga' => '250.000', 'warna' => 'danger'],
            ['nama' => 'VVIP', 'harga' => '300.000', 'warna' => 'warning'],
        ];
    @endphp

    @foreach($tickets as $ticket)

    <div class="col-md-4 col-lg-3">

        <div class="card shadow border-0 rounded-4 h-100 text-center bg-white">

            <div class="card-body d-flex flex-column justify-content-between p-4">

                <div>
                    <h4 class="fw-bold mb-4" style="min-height:70px;">
                        {{ $ticket['nama'] }}
                    </h4>

                    <h5 class="text-secondary mb-4">
                        Rp {{ $ticket['harga'] }}
                    </h5>
                </div>

                <a href="{{ route('user', ['event_id'=>$event_id, 'kategori'=>$ticket['nama']]) }}"
                   class="btn btn-{{ $ticket['warna'] }} rounded-pill w-100">

                    Pilih

                </a>

            </div>

        </div>

    </div>

    @endforeach

</div>