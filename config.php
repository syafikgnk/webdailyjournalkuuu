<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "webdailyjurnalku");

if (!$conn) {
    die("Koneksi gagal");
}
