@extends('layouts.app')
@section('content')
<h2>{{ $event->title }}</h2>
<p><small class="text-muted">{{ \Carbon\Carbon::parse($event->date)->format('d F Y') }}</small></p>

@if($event->image)
    <img src="{{ asset('storage/' . $event->image) }}" class="img-fluid mb-3" alt="{{ $event->title }}">
@endif

<p>{{ $event->description }}</p>
<a href="{{ route('event.public') }}" class="btn btn-secondary mt-3">← Kembali ke Event</a>
@endsection
