<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/home', function () {
    return view('pages.home');
});

Route::get('/user', function (Request $request) { // <-- Perhatikan ada tanda $ di $request
    
    $event_id = $request->query('event_id');
    $kategori = $request->query('kategori');

    return view('pages.user', compact('event_id', 'kategori'));
})->name('user');

Route::get('/events', function () {
    $events = [
        ['id' => 1, 'nama' => 'Persipura vs Persija', 'tanggal' => '2026-05-12', 'lokasi' => 'Stadion Lukas Enembe'],
        ['id' => 2, 'nama' => 'Konser Musik Papua', 'tanggal' => '2026-05-20', 'lokasi' => 'Stadion Lukas Enembe'],
    ];
    return view('events', compact('events'));
})->name('events');

Route::get('/category/{event_id}', function ($event_id) {
    return view('pages.category', compact('event_id'));
})->name('category');

Route::get('/booking/{event_id}/{kategori}', function ($event_id, $kategori) {
    return view('pages.booking', compact('event_id','kategori'));
})->name('booking');

Route::get('/payment', fn() => view('payment'))->name('payment');

Route::get('/success', fn() => view('success'))->name('success');

Route::get('/category/{id}', function ($id) {
    return view('category');
})->name('category');

Route::get('/concert-category/{id}', function ($id) {
    return view('pages.concert-category');
})->name('concert.category');