<form action="#" method="POST" style="max-width:400px; margin:auto;">
    @csrf

    <label>Nama</label><br>
    <input type="text" name="nama" required 
           style="width:100%; padding:10px; margin-bottom:15px;"><br>

    <label>Pilih Tribun</label><br>
    <select id="tribun" name="tribun" 
            style="width:100%; padding:10px; margin-bottom:15px;">
        <option value="">-- Pilih Tribun --</option>
        <option value="50000">Utara - 50k</option>
        <option value="50000">Selatan - 50k</option>
        <option value="50000">Timur - 50k</option>
        <option value="125000">Kat 1 Utara - 125k</option>
        <option value="125000">Kat 1 Selatan - 125k</option>
        <option value="200000">VIP - 200k</option>
        <option value="300000">VVIP - 300k</option>
    </select>

    <label>Jumlah Tiket</label><br>
    <input type="number" id="jumlah" name="jumlah" min="1" max="10" 
           style="width:100%; padding:10px; margin-bottom:15px;"><br>

    <!-- 💰 Total Harga -->
    <h3>Total: Rp <span id="total">0</span></h3>

   <!-- <button type="submit" 
            style="padding:10px 20px; background:#38bdf8; border:none; border-radius:10px;">
        Booking Sekarang
    </button>

    <form action="{{ route('payment') }}">
    <button type="submit">Lanjut Bayar</button>

    <h2>Booking</h2> -->

<p>Event: {{ $event_id }}</p>
<p>Kategori: {{ $kategori }}</p>

<form action="{{ route('payment') }}">
    <button type="submit">Lanjut Pembayaran</button>
</form>
</form>
</form>