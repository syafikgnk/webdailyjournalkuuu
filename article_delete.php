<?php
include "../config.php";
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM articles WHERE id=$id");
header("Location: article.php");
