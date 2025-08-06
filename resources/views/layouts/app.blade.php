<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kopi Jejak Rasa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fdfcf9;
      color: #4b3d33;
    }
    .header-logo {
      height: 60px;
      margin-right: 15px;
    }
    .company-name {
      font-size: 28px;
      font-weight: bold;
      color: #5e3c2c;
      margin-top: 10px;
    }
    .navbar-light .nav-link {
      color: #4b3d33;
    }
    .navbar-light .nav-link:hover {
      color: #8b5e3c;
    }
    .sidebar {
      transition: 0.2s;
      font-weight: 500;
      border-right: 1px solid #ddd;
      padding: 20px;
      height: 100%;
      background: linear-gradient(180deg, #8B5E3C 0%, #A97453 100%);
      color: #fff;
      border-radius: 10px;
      padding: 15px;
      min-height: 145vh; /* Biar sampai bawah */
    }
    .sidebar .menu-box {
    background-color: #fff; /* Putih kotaknya */
    border-radius: 5px;
    margin-bottom: 15px;
    padding: 8px;
  }

    footer {
      font-size: 14px;
      color: #111111;
      background: #f9ce9cff;
    }
    h2 {
      border-bottom: 2px solid #c49a6c;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }
    /* Judul dropdown */
.sidebar .dropdown-toggle {
  background-color: #fff;
  color: #5e3c2c;
  border: none;
  font-weight: 600;
  border-radius: 8px;
  padding: 8px 12px;
  width: 100%;
  text-align: left;
}

/* Menu list */
.sidebar .list-group-item {
  background: transparent;
  color: #5e3c2c;
  border: none;
  padding: 10px 15px;
  font-weight: 500;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: background 0.3s ease-in-out;
}

/* Hover effect */
.sidebar .list-group-item:hover {
  background: rgba(255, 255, 255, 0.15);
  color: #FFDAB9 !important;
}

/* Logout button warna merah */
.sidebar .list-group-item.text-danger {
  color: #e81212ff !important;
}
.sidebar .list-group-item.text-danger:hover {
  background: rgba(255, 0, 0, 0.2);
}

/* Ikon menu */
.sidebar .list-group-item i {
  font-size: 16px;
}

/* Padding horizontal navbar lebih besar */
.navbar-nav .nav-link {
  padding-left: 30px !important;
  padding-right: 30px !important;
  font-weight: 500;
}

/* style kontak */
.text-brown { color: #8B5E3C; }
    .btn-brown {
        background-color: #8B5E3C;
        color: white;
        border: none;
    }
    .btn-brown:hover {
        background-color: #5e3c2c;
    }

  </style>
</head>
<body>

  <!-- Navbar Gabungan -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <!-- Logo + Nama -->
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="{{ asset('img/logo1.png') }}" alt="Logo" style="height: 50px; margin-right: 10px;">
      <span class="fw-bold" style="color:#8B5E3C; font-size: 1.5rem;">Kopi Jejak Rasa</span>
    </a>

    <!-- Tombol menu mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link px-3" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="/profil">Profile</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="/visi-misi">Visi & Misi</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="/produk">Produk Kami</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="/kontak">Kontak</a></li>
        <li class="nav-item"><a class="nav-link px-3" href="/about">About Us</a></li>
      </ul>
    </div>
  </div>
</nav>



  <!-- Layout Grid -->
  <div class="container-fluid mt-3">
    <div class="row">
      <!-- Sidebar Stylish -->
<div class="col-md-2 sidebar rounded shadow-sm">
  <!-- Dropdown Artikel -->
  <div class="mb-3 border rounded bg-white p-2">
    <div class="dropdown">
      <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        Artikel
      </button>
      <ul class="dropdown-menu w-100">
        <li><a class="dropdown-item" href="/artikel/konsep">Konsep</a></li>
        <li><a class="dropdown-item" href="/artikel/teknologi">Teknologi</a></li>
        <li><a class="dropdown-item" href="/artikel/informasi">Informasi</a></li>
      </ul>
    </div>
  </div>

  <!-- Menu Lain -->
  <div class="list-group border rounded bg-white">
    <a href="/event" class="list-group-item list-group-item-action">Event</a>
    <a href="/galeri" class="list-group-item list-group-item-action">Galeri</a>
    <a href="/klien" class="list-group-item list-group-item-action">Klien</a>

    @guest
      <a href="/login" class="list-group-item list-group-item-action text-primary">Sign In</a>
      <a href="/register" class="list-group-item list-group-item-action text-success">Sign Up</a>
    @endguest

    @auth
    @if(Auth::user()->role === 'admin')
      <a href="/dashboard" class="list-group-item list-group-item-action text-dark">🛠️ Admin Panel</a>
      <a href="{{ route('artikel.index') }}" class="list-group-item list-group-item-action text-dark">📄 Kelola Artikel</a>
      <a href="{{ route('event.index') }}" class="list-group-item list-group-item-action text-dark">📅 Kelola Event</a>
    @else
    <a href="/dashboard" class="list-group-item list-group-item-action text-dark">👤 Dashboard Pengguna</a>
  @endif

      <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="list-group-item list-group-item-action text-danger w-100 text-start border-0 bg-white">
          🚪 Logout
        </button>
      </form>
    @endauth
  </div>
</div>


      <!-- Konten Kanan -->
      <div class="col-md-10">
        @yield('content')
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-end p-3 mt-4">
    Design by: Irene Mandayani
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
