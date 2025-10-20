<?php
$host = "localhost";
$user = "root"; // default user XAMPP
$pass = "root"; // default password XAMPP biasanya kosong
$db   = "db_rekomendasi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
