<?php
include "koneksi.php";

// ubah password admin tertentu
$username = "admin"; // ganti sesuai username admin kamu
$new_password_plain = "admin123"; // password baru (plain text)

// hash password
$new_password_hashed = password_hash($new_password_plain, PASSWORD_DEFAULT);

// update ke database
$sql = "UPDATE admin SET password=? WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $new_password_hashed, $username);

if ($stmt->execute()) {
    echo "Password untuk user $username berhasil diupdate (hash baru).";
} else {
    echo "Gagal update password: " . $conn->error;
}

$stmt->close();
$conn->close();
