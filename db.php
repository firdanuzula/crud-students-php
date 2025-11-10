<?php 
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_students';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die('Gagal Koneksi' . mysqli_connect_error());
}
?>