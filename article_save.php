<?php
include "../config.php";

/* DATA TEKS */
$title   = mysqli_real_escape_string($conn, $_POST['title']);
$content = mysqli_real_escape_string($conn, $_POST['content']);

/* SLUG */
$slug = strtolower($title);
$slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
$slug = trim($slug, '-');

/* UPLOAD IMAGE */
$imageName = $_FILES['image']['name'];
$tmp       = $_FILES['image']['tmp_name'];

$folder = "../uploads/";
$ext    = pathinfo($imageName, PATHINFO_EXTENSION);
$allow  = ['jpg','jpeg','png','webp'];

if (!in_array(strtolower($ext), $allow)) {
    die("Format gambar tidak diizinkan");
}

$newName = time() . "_" . $imageName;
move_uploaded_file($tmp, $folder . $newName);

/* SIMPAN KE DB */
$query = "
INSERT INTO articles (title, slug, content, image)
VALUES ('$title', '$slug', '$content', '$newName')
";

mysqli_query($conn, $query);

/* REDIRECT */
header("Location: dashboard.php");
exit;
