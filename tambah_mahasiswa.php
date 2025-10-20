<?php
session_start();
include "koneksi.php";

// Pastikan hanya admin yang bisa mengakses
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$error = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $prodi = trim($_POST['prodi']);

    // Validasi input tidak boleh kosong
    if (empty($nama) || empty($nim) || empty($username) || empty($password) || empty($prodi)) {
        $error = "Semua field wajib diisi.";
    } else {
        // Hash password sebelum disimpan
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO mahasiswa (nama, nim, username, password, prodi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $nim, $username, $hashed_password, $prodi);

        if ($stmt->execute()) {
            $sukses = "Akun mahasiswa berhasil ditambahkan. Anda akan dialihkan...";
            // Arahkan kembali ke halaman mahasiswa setelah 2 detik
            header("refresh:2;url=dashboard_admin.php?page=mahasiswa");
        } else {
            // Cek jika ada error duplikasi NIM/Username
            if ($conn->errno == 1062) {
                 $error = "Gagal menambahkan: NIM atau Username sudah ada yang menggunakan.";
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
    <title>Tambah Akun Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen font-sans py-12">

<div class="w-full max-w-md p-8 space-y-6 bg-white rounded-xl shadow-lg">
    
    <div class="flex justify-center">
      <svg class="w-20 h-20 text-[#114224]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" /></svg>
    </div>

    <h2 class="text-3xl font-bold text-center text-gray-800">
      Daftarkan Mahasiswa
    </h2>

    <?php if ($error): ?>
        <div class="p-4 text-sm rounded-lg bg-red-100 text-red-700" role="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>
    <?php if ($sukses): ?>
        <div class="p-4 text-sm rounded-lg bg-green-100 text-green-700" role="alert">
            <?= $sukses ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="space-y-4">
        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div>
            <label for="nim" class="block text-sm font-medium text-gray-700">NIM</label>
            <input type="text" name="nim" id="nim" class="w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        <div>
            <label for="prodi" class="block text-sm font-medium text-gray-700">Program Studi</label>
            <input type="text" name="prodi" id="prodi" class="w-full px-4 py-2 mt-2 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224] focus:border-[#114224]" required>
        </div>
        
        <div class="pt-2">
            <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-[#114224] rounded-md hover:bg-[#0d321b] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#114224] transition-colors duration-300">
                Simpan Data
            </button>
            <a href="dashboard_admin.php?page=mahasiswa" class="block text-center w-full mt-3 px-4 py-3 font-semibold text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors duration-300">
                Kembali
            </a>
        </div>
    </form>
</div>

</body>
</html>