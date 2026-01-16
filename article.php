<?php
session_start();
require "../config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$articles = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC");
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Akatsuki</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body.light-theme { background:#fff; color:#000; }
body.dark-theme { background:#111; color:#f8f9fa; }

section { padding:80px 0; scroll-margin-top:100px; }

.admin-box {
  background:#222;
  border-left:5px solid red;
}

img.thumb {
  width:80px;
  border-radius:5px;
}
</style>
</head>

<body class="light-theme">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top">
  <div class="container">

    <a class="navbar-brand fw-bold" href="dashboard.php">
      Admin Akatsuki
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNavbar">

      <!-- MENU KIRI -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="article.php">Article</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="gallery.php">Gallery</a>
        </li>
      </ul>

      <!-- MENU KANAN -->
      <div class="d-flex align-items-center gap-2">
        <button id="darkBtn" class="btn btn-sm btn-dark">🌙</button>
        <button id="lightBtn" class="btn btn-sm btn-light">☀️</button>
        <a href="login.php" class="btn btn-sm btn-outline-light">Logout</a>
      </div>

    </div>
  </div>
</nav>

<!-- DASHBOARD -->
<section id="dashboard" class="container mt-5 pt-5">

<!-- <h1 class="text-center mb-4">Dashboard Admin</h1> -->

<div class="alert alert-danger text-center">
  Selamat datang <b><?= $_SESSION['admin']['username']; ?></b><br>
  Kelola seluruh konten Akatsuki di sini
</div>

<!-- ================= ARTIKEL ================= -->
<h3 id="article" class="mb-3">Manajemen Artikel</h3>

<div class="admin-box p-4 rounded mb-5">

<a href="article_add.php" class="btn btn-success mb-3">
  + Tambah Artikel
</a>

<div class="table-responsive">
<table class="table table-dark table-bordered text-center align-middle">
<thead class="table-danger text-dark">
<tr>
  <th>No</th>
  <th>Judul</th>
  <th>Isi</th>
  <th>Gambar</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php if(mysqli_num_rows($articles) > 0){ ?>
<?php while($a = mysqli_fetch_assoc($articles)) { ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($a['title']) ?></td>
  <td><?= substr(strip_tags($a['content']),0,50) ?>...</td>
  <td>
    <?php if($a['image']){ ?>
      <img src="<?= $a['image'] ?>" class="thumb">
    <?php } else { ?>
      <span class="text-muted">No Image</span>
    <?php } ?>
  </td>
  <td class="d-flex justify-content-center gap-2">
    <a href="article_edit.php?id=<?= $a['id'] ?>" class="btn btn-warning btn-sm">
      Edit
    </a>
    <a href="article_delete.php?id=<?= $a['id'] ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus artikel ini?')">
      Hapus
    </a>
  </td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="5">Belum ada artikel</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<!-- ================= GALLERY ================= -->
<h3 id="gallery" class="mb-3">Manajemen Gallery</h3>
<div class="admin-box p-4 rounded mb-5">
  <a href="gallery_add.php" class="btn btn-success mb-3">
    + Tambah Gallery
  </a>
  <p class="text-light">CRUD Gallery siap dikembangkan</p>
</div>

</section>

<footer class="bg-danger text-center py-3 mt-5">
<p class="mb-0 text-light">&copy; 2025 Admin Akatsuki</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const darkBtn = document.getElementById("darkBtn");
const lightBtn = document.getElementById("lightBtn");

darkBtn.onclick = () => {
  document.body.classList.add("dark-theme");
  document.body.classList.remove("light-theme");
}
lightBtn.onclick = () => {
  document.body.classList.add("light-theme");
  document.body.classList.remove("dark-theme");
}
</script>

</body>
</html>
