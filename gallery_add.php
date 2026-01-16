<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Gallery | Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* === GLOBAL === */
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
  align-items:center;
  padding:20px;
}

/* === ADMIN BOX === */
.admin-box {
  background:#222;
  border-left:5px solid #b71c1c;
  border-radius:8px;
  padding:30px;
  width:100%;
  max-width:600px;
  box-shadow:0 0 15px rgba(0,0,0,.6);
}

/* === TITLE === */
.admin-box h2 {
  text-align:center;
  color:#ff5252;
  margin-bottom:25px;
}

/* === FORM === */
.form-label {
  font-weight:600;
}

.form-control {
  background:#111;
  border:1px solid #444;
  color:#fff;
}

.form-control:focus {
  background:#111;
  color:#fff;
  border-color:#b71c1c;
  box-shadow:0 0 0 .25rem rgba(220,53,69,.25);
}

/* === BUTTON === */
.btn-danger {
  background:#b71c1c;
  border:none;
}

.btn-danger:hover {
  background:#8e0000;
}

.btn-secondary {
  background:#333;
  border:none;
}

.btn-secondary:hover {
  background:#444;
}
</style>
</head>

<body>

<div class="center-page">
  <div class="admin-box">

    <h2>Tambah Gallery</h2>

    <form action="gallery_save.php" method="POST" enctype="multipart/form-data">

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <input type="text" name="title" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>

      <div class="text-center mt-4">
        <button class="btn btn-danger px-4">Simpan</button>
        <a href="gallery.php" class="btn btn-secondary ms-2">Kembali</a>
      </div>

    </form>

  </div>
</div>

</body>
</html>
