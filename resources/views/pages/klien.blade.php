@extends('layouts.app')

@section('content')
  <h2>Klien Kami</h2>

  @if($klien->count())
    <div class="row row-cols-2 row-cols-md-4 g-3 mt-3 text-center">
      @foreach($klien as $item)
        <div class="col">
          <div class="card h-100 p-3 shadow-sm">
            <img src="{{ asset('storage/' . $item->logo) }}" class="img-fluid mb-2" style="max-height: 120px;" alt="Logo {{ $item->name }}">
            <div class="card-body p-0">
              <p class="card-text fw-bold">{{ $item->name }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <p>Belum ada data klien.</p>
  @endif
@endsection
