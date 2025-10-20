<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$error = "";
$sukses = "";
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard_admin.php?page=mahasiswa");
    exit;
}

// Ambil data mahasiswa yang akan diedit
$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$mahasiswa = $result->fetch_assoc();
$stmt->close();

if (!$mahasiswa) {
    echo "Data tidak ditemukan.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $username = trim($_POST['username']);
    $prodi = trim($_POST['prodi']);
    $password = trim($_POST['password']);

    // Query update
    $sql_update = "UPDATE mahasiswa SET nama=?, nim=?, username=?, prodi=?";
    $types = "ssss";
    $params = [$nama, $nim, $username, $prodi];

    // Jika password diisi, tambahkan ke query dan hash
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql_update .= ", password=?";
        $types .= "s";
        $params[] = $hashed_password;
    }

    $sql_update .= " WHERE id=?";
    $types .= "i";
    $params[] = $id;

    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        $sukses = "Data mahasiswa berhasil diperbarui.";
        header("refresh:2;url=dashboard_admin.php?page=mahasiswa");
    } else {
        $error = "Gagal memperbarui data: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
        <h3 class="mb-4">Edit Data Mahasiswa</h3>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <?php if ($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($mahasiswa['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($mahasiswa['nim']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($mahasiswa['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
            </div>
            <div class="mb-3">
                <label>Program Studi</label>
                <input type="text" name="prodi" class="form-control" value="<?= htmlspecialchars($mahasiswa['prodi']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            <a href="dashboard_admin.php?page=mahasiswa" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>