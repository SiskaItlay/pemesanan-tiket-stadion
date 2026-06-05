@extends('layouts.app')

@section('title', 'Tiket Stadion')

@section('content')

<section style="
    position:relative;
    height:100vh;
    background:url('{{ asset('image/stadion.webp') }}') center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
">

    <!-- 🔥 Overlay gelap -->
    <div style="
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.6);
    "></div>

    <!-- 🎯 Content -->
    <div style="position:relative; z-index:2; max-width:800px;">

        <h1 style="font-size:50px; font-weight:bold;">
            Pesan Tiket Pertandingan & Event
            <br> Stadion Lukas Enembe
        </h1>

        <p style="margin-top:20px; font-size:18px;">
            Nikmati pertandingan Persipura dan berbagai event seru secara langsung di stadion.
        </p>

       <!-- <p style="margin-top:10px;">
            Harga mulai dari Rp50.000
        </p> -->
       
         <a href="{{ route('events') }}" style="
            display:inline-block;
            margin-top:30px;
            padding:15px 30px;
            background:#e50914;
            color:white;
            font-size:18px;
            border-radius:5px;
            text-decoration:none;
        "> 
            Lihat event →
        </a>
    </div>
    
</section>

@endsection