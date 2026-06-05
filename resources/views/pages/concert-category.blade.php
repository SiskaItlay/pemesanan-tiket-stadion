@extends('layouts.app')

@section('title', 'Concert Ticket')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<section style="
    min-height:99vh;
    padding:60px 30px;
    background:url('{{ asset('image/rasta.jpg') }}') center/cover no-repeat;
    color:black;
">

    <h1 style="
        text-align:center;
        margin-bottom:40px;
        font-size:40px;
    ">
        Pilih Tiket Konser
    </h1>

    <div style="
        display:flex;
        justify-content:center;
        gap:30px;
        flex-wrap:wrap;
        margin-top:200px
    ">

        <!-- FESTIVAL -->
        <div style="
            width:280px;
            padding:30px;
            border-radius:20px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(10px);
            text-align:center;
        ">
            <h2>FESTIVAL</h2>

            <p style="margin:20px 0;">
                Rp 150.000
            </p>

            <a href="{{ route('user', ['event_id'=>2, 'kategori'=>'Festival']) }}" style="
                display:block;
                padding:12px;
                background:#e50914;
                border-radius:10px;
                color:white;
                text-decoration:none;
            ">
                Pilih Tiket
            </a>
        </div>

        <!-- VIP -->
        <div style="
            width:280px;
            padding:30px;
            border-radius:20px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(10px);
            text-align:center;
        ">
            <h2>VIP CONCERT</h2>

            <p style="margin:20px 0;">
                Rp 350.000
            </p>

            <a href="{{ route('user', ['event_id'=>2, 'kategori'=>'VIP Concert']) }}" style="
                display:block;
                padding:12px;
                background:#e50914;
                border-radius:10px;
                color:white;
                text-decoration:none;
            ">
                Pilih Tiket
            </a>
        </div>

        <!-- BACKSTAGE -->
        <div style="
            width:280px;
            padding:30px;
            border-radius:20px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(10px);
            text-align:center;
        ">
            <h2>BACKSTAGE</h2>

            <p style="margin:20px 0;">
                Rp 750.000
            </p>

            <a href="{{ route('user', ['event_id'=>2, 'kategori'=>'Backstage']) }}" style="
                display:block;
                padding:12px;
                background:#e50914;
                border-radius:10px;
                color:white;
                text-decoration:none;
            ">
                Pilih Tiket
            </a>
        </div>

    </div>

</section>

@endsection