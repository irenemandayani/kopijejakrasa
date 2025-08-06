<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Kopi Jejak Rasa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f8f5f2;">

<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <span class="navbar-brand">Admin Panel - Kopi Jejak Rasa</span>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button class="btn btn-outline-light btn-sm">Logout</button>
    </form>
  </div>
</nav>

<div class="container">
  @yield('content')
</div>

<footer class="text-center mt-5 text-muted p-3">
  Panel Admin - Kopi Jejak Rasa
</footer>

</body>
</html>
