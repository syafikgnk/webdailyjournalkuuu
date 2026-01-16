<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Daily Journal - Profile</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #fde1e1;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: #dc3545;
        }
        .navbar .nav-link,
        .navbar .navbar-brand {
            color: #fff !important;
            font-weight: 500;
        }

        /* ===== CONTENT ===== */
        .content {
            background: #fff;
            padding: 50px 0;
            min-height: 80vh;
        }

        .page-title {
            font-size: 42px;
            font-weight: 300;
            border-bottom: 2px solid #f1a1a1;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        /* ===== FORM ===== */
        .form-control {
            background-color: #eef4ff;
        }

        /* ===== FOOTER ===== */
        footer {
            background-color: #dc3545;
            padding: 25px;
            text-align: center;
            color: #fff;
        }

        footer i {
            font-size: 26px;
            margin: 0 10px;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">My Daily Journal</a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="#" class="nav-link">Dashboard</a>
            <a href="#" class="nav-link">Article</a>
            <a href="#" class="nav-link">Gallery</a>
            <span class="nav-link fw-bold">
                <i class="bi bi-person-circle"></i> april
            </span>
        </div>
    </div>
</nav>

<!-- ===== CONTENT ===== -->
<div class="content">
    <div class="container">

        <h1 class="page-title">Profile</h1>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="april">
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Password</label>
                <input type="password" class="form-control" value="****">
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Foto Profil</label>
                <input type="file" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Profil Saat Ini</label>
            </div>

            <button type="submit" class="btn btn-primary px-4">simpan</button>
        </form>

    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
    <i class="bi bi-instagram"></i>
    <i class="bi bi-twitter"></i>
    <i class="bi bi-whatsapp"></i>
    <p class="mt-2 mb-0">Muhammad Hafiz Zikri © 2023</p>
</footer>

</body>
</html>