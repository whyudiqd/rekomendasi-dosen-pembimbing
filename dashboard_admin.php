<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

// Hitung jumlah dosen
$sql_dosen = "SELECT COUNT(*) as total_dosen FROM dosen";
$res_dosen = $conn->query($sql_dosen);
$jml_dosen = $res_dosen->fetch_assoc()['total_dosen'] ?? 0;

// Hitung jumlah mahasiswa
$sql_mahasiswa = "SELECT COUNT(*) as total_mhs FROM mahasiswa";
$res_mhs = $conn->query($sql_mahasiswa);
$jml_mhs = $res_mhs->fetch_assoc()['total_mhs'] ?? 0;

// Parameter halaman, defaultnya 'dashboard'
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Ambil data admin dari database untuk ditampilkan di sidebar
$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
    <aside class="w-64 bg-white shadow-md flex-shrink-0">
        <div class="p-6 flex flex-col items-center border-b">
            <a href="dashboard_admin.php?page=profile">
                <img src="assets/images/admin/<?= htmlspecialchars($admin['foto'] ?? 'profil.jpg') ?>" 
                     class="w-24 h-24 rounded-full object-cover border-4 border-[#114224]" 
                     alt="Foto Profil Admin">
            </a>
            <h3 class="mt-4 text-xl font-semibold text-gray-800">
                <?= htmlspecialchars($admin['nama'] ?? $_SESSION['username']) ?>
            </h3>
            <p class="text-sm text-gray-500">Administrator</p>
        </div>

        <nav class="mt-6">
            <?php
            // Array untuk menu agar lebih mudah dikelola
            $menus = [
                'dashboard'   => ['nama' => 'Dashboard', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>'],
                'dosen'       => ['nama' => 'Dosen', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.663l.001.109m-8.232 8.232c.39.39 1.023.39 1.414 0l4.242-4.242a1 1 0 000-1.414l-4.242-4.242a1 1 0 00-1.414 1.414L8.586 12l-4.243 4.243a1 1 0 000 1.414l4.243 4.243z" /></svg>'],
                'mahasiswa'   => ['nama' => 'Mahasiswa', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222 4 2.222V20M1 12l5.354 2.975M23 12l-5.354 2.975" /></svg>'],
                'skripsi'     => ['nama' => 'pengajuan', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>'],
                'rekomendasi' => ['nama' => 'status Pengajuan', 'ikon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.898 20.572L16.5 21.75l-.398-1.178a3.375 3.375 0 00-2.455-2.456L12.75 18l1.178-.398a3.375 3.375 0 002.455-2.456L16.5 14.25l.398 1.178a3.375 3.375 0 002.456 2.456l1.178.398-1.178.398a3.375 3.375 0 00-2.456 2.456z" /></svg>'],
            ];

            foreach ($menus as $key => $menu) {
                // Tentukan kelas CSS untuk menu aktif dan tidak aktif
                $isActive = ($page == $key);
                $linkClass = $isActive 
                    ? 'bg-[#114224] text-white' // Kelas untuk menu aktif
                    : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'; // Kelas untuk menu non-aktif

                echo "<a href='dashboard_admin.php?page={$key}' class='flex items-center px-6 py-3 font-semibold text-base transition-colors duration-200 {$linkClass}'>";
                echo $menu['ikon'];
                echo "<span class='ml-4'>{$menu['nama']}</span>";
                echo "</a>";
            }
            ?>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="flex justify-between items-center pb-6 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800">
                <?= htmlspecialchars(ucfirst($menus[$page]['nama'] ?? $page)) ?>
            </h1>
            <a href="logout.php" class="flex items-center px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                Logout
            </a>
        </div>

        <div class="mt-8">
            <?php
            // Include halaman sesuai parameter menu
            $file = "pages/page_" . $page . ".php";
            if (file_exists($file)) {
                include $file;
            } else {
                // Tampilan jika halaman tidak ditemukan
                echo "<div class='p-6 text-center bg-white rounded-lg shadow-md'>";
                echo "<h3 class='text-xl font-semibold text-red-600'>Halaman Tidak Ditemukan</h3>";
                echo "<p class='mt-2 text-gray-600'>Maaf, konten untuk halaman <b>'". htmlspecialchars($page) ."'</b> tidak tersedia.</p>";
                echo "</div>";
            }
            ?>
        </div>
    </main>
</div>

</body>
</html>