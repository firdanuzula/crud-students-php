<?php
include 'db.php';
$id = $_GET['id'];

// ambil nama file untuk dihapus dari folder
$result = mysqli_query($conn, "SELECT photo FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
unlink('uploads/' . $row['photo']);

mysqli_query($conn, "DELETE FROM students WHERE id=$id");
header('Location: index.php');
?>
