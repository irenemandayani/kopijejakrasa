@extends('layouts.app')

@section('content')
  <h2>Produk Kami</h2>

  <div class="row row-cols-1 row-cols-md-3 g-4 mt-3">
    <div class="col">
      <div class="card h-10 shadow-sm">
        <img src="{{ asset('img/gulaaren.jpeg') }}" class="card-img-top w-50 mx-auto d-block" alt="GulaAren">
        <div class="card-body">
          <h5 class="card-title">Kopi Susu Gula Aren</h5>
          <p class="card-text">Cocok untuk kamu yang suka manis alami dan kopi yang nggak terlalu pahit.</p>
          <a href="https://wa.me/6283138431939?text=Halo%20saya%20ingin%20pesan%20kopi" 
   target="_blank" 
   class="btn btn-success">
   ☕ Pesan Sekarang
</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-10 shadow-sm">
        <img src="{{ asset('img/saltedcaramel.jpeg') }}" class="card-img-top w-50 mx-auto d-block" alt="SaltedCaramel">
        <div class="card-body">
          <h5 class="card-title">Salted Caramel</h5>
          <p class="card-text">Pas buat kamu yang suka rasa berbeda, creamy tapi tetap ngopi banget.</p>
        <a href="https://wa.me/6283138431939?text=Halo%20saya%20ingin%20pesan%20kopi" 
   target="_blank" 
   class="btn btn-success">
   ☕ Pesan Sekarang
</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-10 shadow-sm">
        <img src="{{ asset('img/vanilla.jpeg') }}" class="card-img-top w-50 mx-auto d-block" alt="Vanilla">
        <div class="card-body">
          <h5 class="card-title">Vanilla Latte</h5>
          <p class="card-text">Pilihan tepat untuk momen santai atau teman kerja yang menenangkan hati.</p>
        <a href="https://wa.me/6283138431939?text=Halo%20saya%20ingin%20pesan%20kopi" 
   target="_blank" 
   class="btn btn-success">
   ☕ Pesan Sekarang
</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-10 shadow-sm">
        <img src="{{ asset('img/butter.jpeg') }}" class="card-img-top w-50 mx-auto d-block" alt="Butter">
        <div class="card-body">
          <h5 class="card-title">Kopi Butterscotch</h5>
          <p class="card-text">Untuk kamu yang suka manis elegan dan rasa kopi yang tetap terasa.</p>
        <a href="https://wa.me/6283138431939?text=Halo%20saya%20ingin%20pesan%20kopi" 
   target="_blank" 
   class="btn btn-success">
   ☕ Pesan Sekarang
</a>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-10 shadow-sm">
        <img src="{{ asset('img/americano1.png') }}" class="card-img-top w-50 mx-auto d-block" alt="Americano">
        <div class="card-body">
          <h5 class="card-title">Kopi Americano</h5>
          <p class="card-text">Cocok untuk kamu yang suka kopi hitam tanpa tambahan susu atau gula, tapi tetap nikmat dan menyegarkan.</p>
        <a href="https://wa.me/6283138431939?text=Halo%20saya%20ingin%20pesan%20kopi" 
   target="_blank" 
   class="btn btn-success">
   ☕ Pesan Sekarang
</a>
        </div>
      </div>
    </div>
  </div>
@endsection