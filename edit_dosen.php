<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['admin_id'])) header("Location: login_admin.php");

$id = $_GET['id'];
$sql = "SELECT * FROM dosen WHERE id=$id";
$res = $conn->query($sql);
$dosen = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $bidang = $_POST['bidang'];
    $email = $_POST['email'];

    $sql_update = "UPDATE dosen SET nama='$nama', bidang_keahlian='$bidang', email='$email' WHERE id=$id";
    if ($conn->query($sql_update) === TRUE) {
        header("Location: dashboard_admin.php");
        exit;
    } else { echo $conn->error; }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Dosen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
        <h3 class="mb-4">Edit Dosen</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Dosen</label>
                <input type="text" name="nama" class="form-control" value="<?= $dosen['nama'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Bidang Keahlian</label>
                <textarea name="bidang" class="form-control" rows="3" required><?= $dosen['bidang_keahlian'] ?></textarea>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $dosen['email'] ?>" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Simpan</button>
            <a href="dashboard_admin.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
