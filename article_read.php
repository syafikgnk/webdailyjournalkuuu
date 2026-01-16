<?php
include "../config.php";
if (!isset($_SESSION['admin'])) {
    header("location:../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Artikel | Admin Akatsuki</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* === GLOBAL (SAMA DENGAN ADD & EDIT) === */
body {
  background:#111;
  color:#f8f9fa;
  font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
}

/* === CENTER PAGE === */
.center-page {
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:flex-start;
  padding:120px 20px 40px;
}

/* === BOX === */
.form-box {
  background:#222;
  border-left:5px solid red;
  border-radius:8px;
  padding:30px;
  width:100%;
  max-width:1000px;
  box-shadow:0 0 15px rgba(0,0,0,.6);
}

/* === TITLE === */
.form-box h2 {
  text-align:center;
  color:#ff5252;
  margin-bottom:25px;
}

/* === TABLE === */
.table {
  margin-bottom:0;
}

.table-dark {
  --bs-table-bg:#111;
  --bs-table-border-color:#444;
}

.table thead {
  background:#b71c1c;
  color:#fff;
}

/* === IMAGE === */
.article-img {
  width:90px;
  border-radius:6px;
}

/* === BUTTON === */
.btn-success {
  background:#2e7d32;
  border:none;
}
.btn-success:hover { background:#1b5e20; }

.btn-warning {
  background:#fbc02d;
  border:none;
  color:#000;
}
.btn-warning:hover { background:#f9a825; }

.btn-danger {
  background:#b71c1c;
  border:none;
}
.btn-danger:hover { background:#8e0000; }
</style>
</head>

<body>

<div class="center-page">
  <div class="form-box">

    <h2>Data Artikel</h2>

    <div class="table-responsive">
      <table class="table table-dark table-bordered align-middle text-center">
        <thead>
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Gambar</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($d=mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['title']) ?></td>
            <td><?= substr(strip_tags($d['content']),0,80) ?>...</td>
            <td>
              <?php if($d['image']): ?>
                <img src="<?= $d['image'] ?>" class="article-img">
              <?php else: ?>
                <small>-</small>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>

  </div>
</div>

</body>
</html>
