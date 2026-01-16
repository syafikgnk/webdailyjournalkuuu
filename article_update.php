<?php
include "../config.php";

$id      = $_POST['id'];
$title   = $_POST['title'];
$content = $_POST['content'];

mysqli_query($conn, "UPDATE articles 
                     SET title='$title', content='$content'
                     WHERE id=$id");

header("Location: article.php");
