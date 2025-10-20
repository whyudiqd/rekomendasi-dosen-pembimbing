<?php
$host = "mysql.railway.internal";
$user = "root"; // default user XAMPP
$pass = "sFDoSuxdRSrJJLJlHhmRbOrEEVwRJxBh"; // default password XAMPP biasanya kosong
$db   = "railway";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
