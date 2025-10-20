<?php
session_start();
include "koneksi.php";

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Gunakan prepared statement untuk keamanan
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Redirect kembali ke halaman daftar mahasiswa
        header("Location: dashboard_admin.php?page=mahasiswa");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    // Redirect jika tidak ada ID
    header("Location: dashboard_admin.php?page=mahasiswa");
    exit;
}
?>