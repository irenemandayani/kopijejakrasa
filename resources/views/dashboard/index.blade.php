@extends('layouts.app')

@section('content')
  <h2>Dashboard</h2>

  @if(Auth::user()->role === 'admin')
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <hr>
    <h4>Upload Artikel</h4>
    <form method="POST" action="/upload-artikel" enctype="multipart/form-data">
      @csrf
      <input type="text" name="title" class="form-control mb-2" placeholder="Judul Artikel" required>
      <textarea name="content" class="form-control mb-2" placeholder="Isi Artikel" required></textarea>
      <input type="text" name="category" class="form-control mb-2" placeholder="Kategori" required>
      <input type="file" name="file" class="form-control mb-2">
      <button class="btn btn-primary">Upload Artikel</button>
    </form>

    <hr>
    <h4>Upload Foto Galeri</h4>
    <form method="POST" action="/upload-galeri" enctype="multipart/form-data">
      @csrf
      <input type="file" name="image" class="form-control mb-2" required>
      <input type="text" name="caption" class="form-control mb-2" placeholder="Caption foto">
      <button class="btn btn-success">Upload Galeri</button>
    </form>

    <hr>
    <h4>Tambah Klien</h4>
    <form method="POST" action="/upload-klien" enctype="multipart/form-data">
      @csrf
      <input type="text" name="name" class="form-control mb-2" placeholder="Nama Klien" required>
      <input type="file" name="logo" class="form-control mb-2" required>
      <button class="btn btn-warning">Tambah Klien</button>
    </form>

  @else
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    <p>Kamu login sebagai <strong>kopiers</strong>. Fitur upload hanya tersedia untuk admin.</p>
  @endif
@endsection
