@extends('layouts.app')

@section('content')
  <h2>Galeri Kopi Jejak Rasa</h2>

  @if($galeri->count())
    <div class="row g-3">
  @foreach($galeri as $item)
    <div class="col-6 col-md-3 text-center">
      <img src="{{ asset('storage/' . $item->image) }}" class="img-thumbnail" style="max-width: 200px;" alt="Foto Galeri">
      <p class="mt-2">{{ $item->caption }}</p>
    </div>
  @endforeach
</div>

  @else
    <p>Belum ada foto di galeri.</p>
  @endif
@endsection
