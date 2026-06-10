<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pemrograman Web2')</title>
    
    <!--  AOS CSS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@next/dist/aos.css" rel="stylesheet">
    
    <!--  Bootstrap 5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
   
    <nav class="navbar navbar-expand-lg bg-warning">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Web 2 - A</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="/">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/profil">Profil</a>
            </li>
            
            <!-- Menu Fakultas -->
            <li class="nav-item">
              <a class="nav-link" href="/fakultas">Fakultas</a>
            </li>
            
            <!-- Menu Prodi -->
            <li class="nav-item">
              <a class="nav-link" href="/prodi">Prodi</a>
            </li>
            
            <!-- Menu Mahasiswa -->
            <li class="nav-item">
              <a class="nav-link" href="/mahasiswa">Mahasiswa</a>
            </li>
            
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                Dropdown
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search"/>
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

    <!-- Konten dari child view akan masuk di sini -->
    @yield('content')

    <!--  Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!--  AOS JS (Animate On Scroll) - HARUS DI DALAM <body> -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
     <script>
      // Inisialisasi AOS
      AOS.init({
        duration: 1000,    // durasi animasi (ms)
        once: true,        // animasi hanya sekali saat scroll
        offset: 100        // trigger animasi 100px sebelum elemen terlihat
      });
    </script>
  </body>
</html>