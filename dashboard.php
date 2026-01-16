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
    <title>My Daily Journal - Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #fcf5f5;
            font-family: 'Segoe UI', sans-serif;
        }

       .admin-navbar {
    background-color: #dc3545; /* merah */
    padding: 12px 0;
}

.admin-navbar .nav-link {
    color: #fff !important;
    font-weight: 500;
    margin: 0 8px;
}

.admin-navbar .nav-link.active {
    text-decoration: underline;
}

.icon-btn {
    border: none;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}

.icon-btn.dark {
    background: #212529;
    color: #fff;
}

.icon-btn.light {
    background: #fff;
    color: #000;
}
.navbar-nav {
    margin-left: 20px;
}



        /* Content */
        .content {
            background: #fff;
            padding: 60px 0;
        }

        .page-title {
            font-size: 42px;
            font-weight: 300;
            border-bottom: 2px solid #f1a1a1;
            padding-bottom: 10px;
            margin-bottom: 40px;
        }

        /* Avatar */
        .avatar {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            margin: 20px auto;
        }

        /* Cards */
        .stat-card {
            border: 2px solid #f25f5c;
            border-radius: 10px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .stat-icon {
            font-size: 22px;
            margin-right: 10px;
        }

        .badge-count {
            background: #e63946;
            color: #fff;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
        }

        /* Footer */
        footer {
            background-color: #f8caca;
            padding: 25px;
            text-align: center;
        }

        footer i {
            font-size: 26px;
            margin: 0 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar">
    <div class="container">

        <!-- LEFT -->
        <a class="navbar-brand fw-bold me-4" href="#">Admin Akatsuki</a>

        <!-- MENU (GESER KE KIRI) -->
        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav ms-3 mb-2 mb-lg-0">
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
        </div>

        <!-- RIGHT -->
        <div class="d-flex align-items-center gap-2">
            <button class="icon-btn dark">🌙</button>
            <button class="icon-btn light">☀️</button>
            <a href="login.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>

    </div>
</nav>



<!-- CONTENT -->
<div class="content">
    <div class="container text-center">

        <div class="text-start">
            <h1 class="page-title">Dashboard</h1>
        </div>

        <div class="alert alert-danger text-center">
        Selamat datang <b><?= $_SESSION['admin']['username']; ?></b><br>
        </div>

        <div class="avatar"></div>

        <!-- STAT CARDS -->
        <div class="row justify-content-center mt-5 g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <i class="bi bi-newspaper stat-icon"></i>
                        <strong>Article</strong>
                    </div>
                    <div class="badge-count">6</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <i class="bi bi-camera stat-icon"></i>
                        <strong>Gallery</strong>
                    </div>
                    <div class="badge-count">2</div>
                </div>
            </div>
        <