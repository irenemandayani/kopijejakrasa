@extends('layouts.app')

@section('content')
<h2>Artikel Kopi Jejak Rasa</h2>

@foreach ($articles as $article)
<div class="card mb-3">
    <div class="card-body">
        <h5>{{ $article['title'] }}</h5>
        <small>{{ \Carbon\Carbon::parse($article['date'])->format('d M Y') }} | {{ ucfirst($article['category']) }}</small>
        <p class="mt-2">{{ $article['content'] }}</p>
    </div>
</div>
@endforeach

@endsection
