@extends('layouts.app')
@section('content')

<div class="container mt-4">
    <h2>Hubungi Kami</h2>

    <div class="row g-4">
        <!-- Informasi Kontak -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0" style="background-color:#fdf8f4;">
                <div class="card-body">
                    <h5 class="card-title text-brown">Informasi Kontak</h5>
                    <p><i class="bi bi-geo-alt-fill text-brown"></i> Mladri Bantulan Margokaton Seyegan Sleman, DIY</p>
                    <p><i class="bi bi-telephone-fill text-brown"></i> +62 831 3843 1939</p>
                    <p><i class="bi bi-envelope-fill text-brown"></i> info@kopijejakrasa.com</p>
                    <p><i class="bi bi-clock-fill text-brown"></i> Senin - Sabtu: 08:00 - 21:00</p>
                </div>
            </div>
        </div>

        <!-- Form Kirim Pesan -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-brown">Kirim Pesan</h5>
                    <form>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" placeholder="Nama Anda" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Email Anda" required>
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-brown">Kirim</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="col-12">
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body p-0">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.0520203093535!2d110.42111957486347!3d-7.88593449211538!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5783b5c9b0d1%3A0x2d8c2f7bb9b30f15!2sCoffee%20Shop!5e0!3m2!1sen!2sid!4v1692102840986!5m2!1sen!2sid"
                        width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
