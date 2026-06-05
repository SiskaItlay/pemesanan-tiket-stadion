@extends('layouts.app')

@section('title', 'Event')

@section('content')

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0F0F0F;
}

/* CARD */
.event-card{
    background:#0F0F0F;
    border-radius:25px;
    padding:40px;
    color:white;
    height:100%;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.event-card:hover{
    transform:translateY(-8px);
}

/* IMAGE */
.event-image{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:50%;
    background:white;
    padding:10px;
}

/* BUTTON */
.btn-ticket{
    background:red;
    color:white;
    border:none;
    padding:14px;
    border-radius:12px;
    width:100%;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
    transition:0.3s;
}

.btn-ticket:hover{
    background:#cc0000;
    color:white;
}

/* BUTTON KONSER */
.btn-concert{
    background:#ffc107;
    color:black;
}

.btn-concert:hover{
    background:#e0a800;
    color:black;
}

</style>

<section class="py-5 min-vh-100">

    <div class="container">

        <!-- TITLE -->
        <div class="text-center text-white mb-5">

            <h1 class="fw-bold display-5">
                EVENT STADION LUKAS ENEMBE
            </h1>

            <p class="text-light">
                Pilih pertandingan atau konser favorit Anda
            </p>

        </div>

        <!-- ROW -->
        <div class="row g-4 justify-content-center">

            <!-- ================= PERTANDINGAN ================= -->
            <div class="col-lg-5">

                <div class="event-card text-center">

                    <!-- DATE -->
                    <p class="mb-2">
                        08 May 2026 • 19:00 WIT
                    </p>

                    <p class="mb-5">
                        📍 Stadion Lukas Enembe
                    </p>

                    <!-- TEAM -->
                    <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap mb-5">

                        <!-- TEAM 1 -->
                        <div>

                            <img src="{{ asset('image/persipura.png') }}"
                                 class="event-image mb-3">

                            <h5 class="fw-bold">
                                PERSIPURA
                            </h5>

                        </div>

                        <!-- VS -->
                        <h1 class="fw-bold text-danger">
                            VS
                        </h1>

                        <!-- TEAM 2 -->
                        <div>

                            <img src="{{ asset('image/adhyaksa.png') }}"
                                 class="event-image mb-3">

                            <h5 class="fw-bold">
                                ADHYAKSA FC
                            </h5>

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <a href="{{ route('category', 1) }}"
                       class="btn-ticket">

                        BELI TIKET

                    </a>

                </div>

            </div>

            <!-- ================= KONSER ================= -->
            <div class="col-lg-5">

                <div class="event-card text-center">

                    <!-- DATE -->
                    <p class="mb-2">
                        20 June 2026 • 20:00 WIT
                    </p>

                    <p class="mb-4">
                        🎵 Stadion Lukas Enembe
                    </p>

                    <!-- IMAGE -->
                    <img src="{{ asset('image/poster.png') }}"
                         class="event-image mb-4">

                    <!-- TITLE -->
                    <h2 class="fw-bold mb-3">
                        BOB MARLEY
                    </h2>

                    <p class="text-light mb-5">
                        Live Concert & Reggae Night
                    </p>

                    <!-- BUTTON -->
                    <a href="{{ route('concert.category', 2) }}"
                       class="btn-ticket btn-concert">

                        BELI TIKET KONSER

                    </a>

                </div>

            </div>


             <div class="col-lg-5">

                <div class="event-card text-center">

                    <!-- DATE -->
                    <p class="mb-2">
                        14 July 2026 • 20:00 WIT
                    </p>

                    <p class="mb-4">
                        🎵 Stadion Lukas Enembe
                    </p>

                    <!-- IMAGE -->
                    <img src="{{ asset('image/wiz.jpg') }}"
                         class="event-image mb-4">

                    <!-- TITLE -->
                    <h2 class="fw-bold mb-3">
                        WIZ KHALIFA
                    </h2>

                    <p class="text-light mb-5">
                        Live Concert & Reggae Night
                    </p>

                    <!-- BUTTON -->
                    <a href="{{ route('concert.category', 2) }}"
                       class="btn-ticket btn-concert">

                        BELI TIKET KONSER

                    </a>

                </div>

            </div>


             <div class="col-lg-5">

                <div class="event-card text-center">

                    <!-- DATE -->
                    <p class="mb-2">
                        09 June 2026 • 20:00 WIT
                    </p>

                    <p class="mb-4">
                        🎵 Stadion Lukas Enembe
                    </p>

                    <!-- IMAGE -->
                    <img src="{{ asset('image/One-Scoot.png') }}"
                         class="event-image mb-4">

                    <!-- TITLE -->
                    <h2 class="fw-bold mb-3">
                        ONESCOOT
                    </h2>

                    <p class="text-light mb-5">
                        Live Concert & Reggae Night
                    </p>

                    <!-- BUTTON -->
                    <a href="{{ route('concert.category', 2) }}"
                       class="btn-ticket btn-concert">

                        BELI TIKET KONSER

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection