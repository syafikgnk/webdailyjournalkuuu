<?php
session_start();
require "../config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$gallery = mysqli_query($conn, "
    SELECT g.*, a.username 
    FROM gallery g
    JOIN admin a ON g.admin_id = a.id
    ORDER BY g.id DESC
");

$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gallery | My Daily Journal</title>

<link rel="stylesheet" href="../assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* cuma tambahan kecil, selebihnya ikut CSS web elo */
.gallery-thumb {
  width: 260px;
  border-radius: 6px;
  object-fit: cover;
}
.table th {
  background:#212529;
  color:#fff;
}
.action-btn {
  display:flex;
  gap:6px;
  justify-content:center;
}
</style>
</head>

<body>
    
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

<div class="container mt-5 pt-4">

  <!-- JUDUL -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-light">Gallery</h2>
  </div>

  <hr>

  <!-- ACTION BAR -->
  <div class="d-flex justify-content-between mb-3">
    <a href="gallery_add.php" class="btn btn-secondary">
      + Tambah Gallery
    </a>

    <div class="input-group w-25">
      <input type="text" id="searchGallery" class="form-control" placeholder="Cari Gallery...">
      <span class="input-group-text">🔍</span>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-responsive">
  <table class="table align-middle">
    <thead>
      <tr>
        <th width="50">No</th>
        <th width="300">Deskripsi</th>
        <th>Gambar</th>
        <th width="120" class="text-center">Aksi</th>
      </tr>
    </thead>
    <tbody id="galleryData">

    <?php if(mysqli_num_rows($gallery) > 0){ ?>
    <?php while($g = mysqli_fetch_assoc($gallery)) { ?>
      <tr>
        <td><?= $no++ ?></td>
        <td>
          <strong><?= htmlspecialchars($g['title']) ?></strong><br>
          <small class="text-muted">
            pada : <?= date("Y-m-d H:i:s", strtotime($g['created_at'])) ?><br>
            oleh : <?= htmlspecialchars($g['username']) ?>
          </small>
        </td>
        <td>
          <img src="../uploads/gallery/<?= $g['image'] ?>" class="gallery-thumb">
        </td>
        <td>
          <div class="action-btn">
            <a href="gallery_edit.php?id=<?= $g['id'] ?>" class="btn btn-success btn-sm">✏</a>
            <a href="gallery_delete.php?id=<?= $g['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Hapus gallery ini?')">✖</a>
          </div>
        </td>
      </tr>
    <?php } ?>
    <?php } else { ?>
      <tr>
        <td colspan="4" class="text-center text-muted">
          Belum ada gallery
        </td>
      </tr>
    <?php } ?>

    </tbody>
  </table>
  </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- AJAX SEARCH -->
<script>
$("#searchGallery").on("keyup", function(){
  let q = $(this).val();
  $.get("gallery_search.php", { q:q }, function(data){
    $("#galleryData").html(data);
  });
});
</script>

</body>
</html>
