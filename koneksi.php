<?php
$host = "localhost";
$user = "root";
$pass = "Agus.2015";
$database = "feedback_db";

$conn = mysqli_connect($host, $user, $pass, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>