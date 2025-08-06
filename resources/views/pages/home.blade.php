@extends('layouts.app')

@section('content')
<!-- Carousel / Slider -->
<div id="kopiCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="{{ asset('img/slider1.png') }}" class="d-block w-100" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h1 class="fw-bold">Kopi Jejak Rasa</h1>
        <p class="fs-5">Menjelajahi cita rasa kopi Nusantara</p>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="{{ asset('img/slider2.png') }}" class="d-block w-100" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h1 class="fw-bold">Dari Petani Lokal</h1>
        <p class="fs-5">Biji kopi pilihan langsung dari sumbernya</p>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="{{ asset('img/slider3.png') }}" class="d-block w-100" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h1 class="fw-bold">Rasakan Bedanya</h1>
        <p class="fs-5">Kopi dengan kualitas dan rasa istimewa</p>
      </div>
    </div>

  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#kopiCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#kopiCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Konten tambahan -->
<div class="container mt-5">
  <h2 class="text-center mb-4">Selamat Datang di Kopi Jejak Rasa</h2>
  <p class="text-center">Kami hadir untuk membawa cita rasa kopi Nusantara langsung ke cangkir Anda. Dari petani lokal hingga proses roasting modern, kami menjaga kualitas di setiap langkah.</p>
</div>
@endsection
