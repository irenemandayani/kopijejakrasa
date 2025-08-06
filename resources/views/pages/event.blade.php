@extends('layouts.app')
@section('content')
<h2>Event Kopi Jejak Rasa</h2>

<div class="row row-cols-1 row-cols-md-3 g-4 mt-3">
    @forelse($events as $event)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @if(!empty($event['image']))
                    <img src="{{ asset($event['image']) }}" class="card-img-top" alt="{{ $event['title'] }}">
                @else
                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $event['title'] }}</h5>
                    <p class="card-text">{{ Str::limit($event['description'], 100) }}</p>
                </div>
                <div class="card-footer">
                    <small class="text-muted">{{ \Carbon\Carbon::parse($event['date'])->format('d M Y') }}</small>
                </div>
            </div>
        </div>
    @empty
        <p>Tidak ada event saat ini.</p>
    @endforelse
</div>
@endsection
