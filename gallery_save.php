<?php
session_start();
require "../config.php";

/* ================== SECURITY ================== */
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

/* ================== DATA ================== */
$title = mysqli_real_escape_string($conn, $_POST['title']);
$admin_id = $_SESSION['admin']['id'];

$image_name = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

/* ================== VALIDASI ================== */
if ($title == "" || $image_name == "") {
    header("Location: gallery_add.php?error=empty");
    exit;
}

/* ================== UPLOAD IMAGE ================== */
$ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','webp'];

if (!in_array($ext, $allowed)) {
    header("Location: gallery_add.php?error=type");
    exit;
}

$new_name = "gallery_" . time() . "_" . rand(100,999) . "." . $ext;
$upload_path = "../uploads/gallery/" . $new_name;

if (!move_uploaded_file($tmp, $upload_path)) {
    header("Location: gallery_add.php?error=upload");
    exit;
}

/* ================== SAVE TO DB ================== */
$query = "
INSERT INTO gallery (title, image, admin_id)
VALUES ('$title', '$new_name', '$admin_id')
";

mysqli_query($conn, $query);

/* ================== REDIRECT ================== */
header("Location: gallery.php?success=1");
exit;
