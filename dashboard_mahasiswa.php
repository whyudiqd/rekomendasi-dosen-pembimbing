<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['mahasiswa_id'])) {
    header("Location: login.html");
    exit;
}

$mahasiswa_id = $_SESSION['mahasiswa_id'];
$nama_mahasiswa = $_SESSION['nama'];
$page = $_GET['page'] ?? 'buat_pengajuan'; // Halaman default
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
    <aside class="w-64 bg-white shadow-md flex-shrink-0">
        <div class="p-6 text-center border-b">
            <h2 class="text-2xl font-bold text-[#114224]">Mahasiswa</h2>
            <p class="mt-2 text-gray-600"><?= htmlspecialchars($nama_mahasiswa) ?></p>
        </div>

        <nav class="mt-6">
            <?php
            $menus = [
                'buat_pengajuan' => ['nama' => 'Buat Pengajuan', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
                'status_pengajuan' => ['nama' => 'Status Pengajuan', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
            ];

            foreach ($menus as $key => $menu) {
                $isActive = ($page == $key);
                $linkClass = $isActive ? 'bg-[#114224] text-white' : 'text-gray-600 hover:bg-gray-100';
                echo "<a href='?page={$key}' class='flex items-center px-6 py-3 font-semibold text-base transition-colors duration-200 {$linkClass}'>";
                echo $menu['ikon'] . "<span class='ml-4'>{$menu['nama']}</span>";
                echo "</a>";
            }
            ?>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="flex justify-between items-center pb-6 border-b">
            <h1 class="text-3xl font-bold text-gray-800">
                <?= htmlspecialchars($menus[$page]['nama'] ?? 'Dashboard') ?>
            </h1>
            <a href="logout.php" class="flex items-center px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                Logout
            </a>
        </div>
        <div class="mt-8">
            <?php
            $file = "pages_mahasiswa/page_" . $page . ".php";
            if (file_exists($file)) {
                include $file;
            } else {
                echo "<div class='p-6 text-center bg-white rounded-lg shadow-md'><h3 class='text-xl font-semibold text-red-600'>Halaman tidak ditemukan.</h3></div>";
            }
            ?>
        </div>
    </main>
</div>
</body>
</html>