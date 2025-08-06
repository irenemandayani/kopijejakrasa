@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h2>{{ $article->title }}</h2>
    <small>{{ $article->date->format('d M Y') }} | {{ ucfirst($article->category) }}</small>
    <hr>
    <p>{{ $article->content }}</p>
    <a href="{{ route('artikel.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
