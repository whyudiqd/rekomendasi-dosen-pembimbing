<?php
session_start();
include "koneksi.php";

// Keamanan: Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['username'])) { // Menggunakan session 'username' dari dashboard admin
    header("Location: login.html");
    exit;
}

$error = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $bidang = trim($_POST['bidang']);
    $email = trim($_POST['email']);
    

    // Validasi input tidak boleh kosong
    if (empty($nama) || empty($bidang) || empty($email)) {
        $error = "Semua field wajib diisi.";
    } else {
    
        
        // KEAMANAN: Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO dosen (nama, bidang_keahlian, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $bidang, $email);

        if ($stmt->execute()) {
            $sukses = "Data dosen berhasil ditambahkan! Mengalihkan...";
            // Arahkan kembali ke halaman dosen setelah 2 detik
            header("refresh:2;url=dashboard_admin.php?page=dosen");
        } else {
            // Cek jika ada error duplikasi email
            if ($conn->errno == 1062) {
                 $error = "Gagal menambahkan: Email sudah terdaftar.";
            } else {
                 $error = "Terjadi kesalahan pada database: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen font-sans py-12">

<div class="w-full max-w-md p-8 space-y-6 bg-white rounded-xl shadow-lg">
    
    <div class="flex justify-center">
      <svg class="w-20 h-20 text-[#114224]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.663l.001.109m-8.232 8.232c.39.39 1.023.39 1.414 0l4.242-4.242a1 1 0 000-1.414l-4.242-4.242a1 1 0 00-1.414 1.414L8.586 12l-4.243 4.243a1 1 0 000 1.414l4.243 4.243z" /></svg>
    </div>

    <h2 class="text-3xl font-bold text-center text-gray-800">
      Tambah Data Dosen
    </h2>
    
    <?php if ($error): ?>
        <div class="p-4 text-sm rounded-lg bg-red-100 text-red-700"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($sukses): ?>
        <div class="p-4 text-sm rounded-lg bg-green-100 text-green-700"><?= $sukses ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="space-y-4">
        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Dosen</label>
            <input type="text" name="nama" id="nama" class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div>
            <label for="bidang" class="block text-sm font-medium text-gray-700">Bidang Keahlian</label>
            <textarea name="bidang" id="bidang" rows="3" class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring-[#114224] focus:border-[#114224]" required></textarea>
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div class="pt-2 space-y-3">
            <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-[#114224] rounded-md hover:bg-[#0d321b] transition-colors">
                Tambah Dosen
            </button>
            <a href="dashboard_admin.php?page=dosen" class="block text-center w-full px-4 py-3 font-semibold text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">
                Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>