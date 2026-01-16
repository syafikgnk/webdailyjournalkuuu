<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Akatsuki Fanpage</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body.light-theme {
      background-color: #ffffff;
      color: #000000;
    }

    body.dark-theme {
      background-color: #111111;
      color: #f8f9fa;
    }

    body.dark-theme .navbar {
      background-color: #222 !important;
    }

    section {
      padding: 80px 0;
      scroll-margin-top: 90px;
    }

    .navbar {
      transition: background-color 0.3s, box-shadow 0.3s;
    }

    .navbar.scrolled {
      background-color: #b71c1c !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.6);
    }
  </style>
</head>

<body class="light-theme">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top">
  <div class="container">

    <a class="navbar-brand fw-bold" href="#home">Akatsuki</a>

    <div class="collapse navbar-collapse show">
      <ul class="navbar-nav ms-auto align-items-center gap-2">

        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>

        <li class="nav-item">
          <button id="darkBtn" class="btn btn-sm btn-dark">🌙</button>
        </li>
        <li class="nav-item">
          <button id="lightBtn" class="btn btn-sm btn-light">☀️</button>
        </li>

        <!-- LOGIN / PROFILE -->
        <?php if (!isset($_SESSION['user'])) { ?>

  <!-- LOGIN -->
  <!-- <div class="dropdown">
    <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
      Login
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="login.php">User</a></li>
      <li><a class="dropdown-item" href="admin/login.php">Admin</a></li>
    </ul>
  </div> -->

<?php } else { ?>

  <!-- PROFILE -->
  <div class="dropdown">
    <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
      👤 <?= $_SESSION['user']['name'] ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="profile.php">Profile</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item text-danger" href="login.php">Logout</a></li>
    </ul>
  </div>

<?php } ?>

      </ul>
    </div>
  </div>
</nav>

<!-- HOME -->
<section id="home" class="container mt-5 pt-5">
  <h1 class="text-center mb-4">Organisasi Akatsuki</h1>

  <div class="card bg-secondary text-light p-3 mb-4">
    <h4>Identitas</h4>
    <p>Nama: Muhamad Syafiq Hashfi Iftifazhudin<br>NIM: A11.2024.15797</p>
  </div>

  <h2 class="text-center mb-4">Artikel Akatsuki</h2>

  <div class="table-responsive">
    <table class="table table-dark table-bordered text-center align-middle">
      <thead class="table-danger text-dark">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Isi</th>
          <th>Gambar</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Pemimpin Akatsuki</td>
          <td>Pain memimpin organisasi Akatsuki.</td>
          <td><img src="https://www.bing.com/th/id/OIP._q_Qwk9ULfWzOoQzzQ7SugHaKe?w=120" class="img-fluid rounded"></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<!-- GALLERY -->
<section id="gallery" class="container text-center">
  <h1 class="mb-4">Gallery</h1>
  <div class="row g-3">
    <div class="col-6 col-md-3"><img src="https://www.bing.com/th/id/OIP.S-Roa3glF36GuOnlRWYgwgHaMQ?w=150" class="img-fluid rounded"></div>
    <div class="col-6 col-md-3"><img src="https://www.bing.com/th/id/OIP._q_Qwk9ULfWzOoQzzQ7SugHaKe?w=150" class="img-fluid rounded"></div>
  </div>
</section>

<!-- SCHEDULE -->
<section id="schedule" class="container text-center">
  <h1 class="mb-4">Schedule</h1>
  <div class="row g-3">
    <div class="col-md-3"><div class="border rounded p-3">Diskusi</div></div>
    <div class="col-md-3"><div class="border rounded p-3">Latihan</div></div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="container">
  <h1 class="text-center mb-4">About Me</h1>
  <p class="text-center">Mahasiswa Universitas Dian Nuswantoro</p>
</section>

<!-- KONTAK -->
<section id="kontak" class="container">
  <h1 class="text-center mb-4">Kontak</h1>
  <form class="bg-secondary p-4 rounded text-light">
    <input type="text" class="form-control mb-2" placeholder="Nama">
    <input type="email" class="form-control mb-2" placeholder="Email">
    <textarea class="form-control mb-2" placeholder="Pesan"></textarea>
    <button class="btn btn-danger w-100">Kirim</button>
  </form>
</section>

<footer class="bg-danger text-center py-3 mt-4 text-light">
  &copy; 2025 Akatsuki Fanpage
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const darkBtn = document.getElementById("darkBtn");
const lightBtn = document.getElementById("lightBtn");

darkBtn.onclick = () => {
  document.body.classList.add("dark-theme");
  document.body.classList.remove("light-theme");
};

lightBtn.onclick = () => {
  document.body.classList.add("light-theme");
  document.body.classList.remove("dark-theme");
};
</script>

</body>
</html>
