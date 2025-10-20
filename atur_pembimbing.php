<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

$skripsi_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($skripsi_id == 0) {
    header("Location: dashboard_admin.php?page=rekomendasi");
    exit;
}

$feedback = null;

// PROSES FORM SAAT DISUBMIT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $final_dosen_id = $_POST['final_dosen_id'] ?? null;
    $id_skripsi_form = $_POST['skripsi_id'] ?? 0;

    if ($final_dosen_id && $id_skripsi_form == $skripsi_id) {
        $stmt = $conn->prepare("UPDATE skripsi SET final_dosen_id = ? WHERE id = ?");
        $stmt->bind_param("ii", $final_dosen_id, $skripsi_id);
        if ($stmt->execute()) {
            $feedback = ['type' => 'success', 'message' => 'Dosen pembimbing final berhasil ditetapkan! Mengalihkan...'];
            header("refresh:2;url=dashboard_admin.php?page=rekomendasi");
        } else {
            $feedback = ['type' => 'error', 'message' => 'Gagal memperbarui data.'];
        }
        $stmt->close();
    } else {
        $feedback = ['type' => 'error', 'message' => 'Pilih salah satu dosen.'];
    }
}

// AMBIL DATA UNTUK DITAMPILKAN
// 1. Data Skripsi, Mahasiswa, dan Pilihan Dosen
$query_skripsi = "
    SELECT s.judul, s.kata_kunci, m.nama AS mahasiswa_nama, m.nim, 
           d1.nama as pilihan_1, d2.nama as pilihan_2, s.pilihan_dospem_1, s.pilihan_dospem_2
    FROM skripsi s
    JOIN mahasiswa m ON s.mahasiswa_id = m.id
    LEFT JOIN dosen d1 ON s.pilihan_dospem_1 = d1.id
    LEFT JOIN dosen d2 ON s.pilihan_dospem_2 = d2.id
    WHERE s.id = ?
";
$stmt_skripsi = $conn->prepare($query_skripsi);
$stmt_skripsi->bind_param("i", $skripsi_id);
$stmt_skripsi->execute();
$skripsi_data = $stmt_skripsi->get_result()->fetch_assoc();

if (!$skripsi_data) {
    die("Data pengajuan tidak ditemukan.");
}

// 2. Data Rekomendasi Awal (Dosen dan Skornya)
$query_rekomendasi = "
    SELECT r.dosen_id, r.skor, d.nama as dosen_nama
    FROM rekomendasi r
    JOIN dosen d ON r.dosen_id = d.id
    WHERE r.skripsi_id = ?
    ORDER BY r.skor DESC
";
$stmt_rekomendasi = $conn->prepare($query_rekomendasi);
$stmt_rekomendasi->bind_param("i", $skripsi_id);
$stmt_rekomendasi->execute();
$rekomendasi_list = $stmt_rekomendasi->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Dosen Pembimbing</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-12">

<div class="w-full max-w-4xl p-8 space-y-6 bg-white rounded-xl shadow-lg">
    <h2 class="text-3xl font-bold text-center text-gray-800">Atur Dosen Pembimbing Final</h2>

    <?php if ($feedback): ?>
        <div class="p-4 mb-4 text-sm rounded-lg <?= $feedback['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
            <?= htmlspecialchars($feedback['message']) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-4">
        <div class="md:col-span-1 border-r border-gray-200 pr-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Informasi Pengajuan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <label class="font-medium text-gray-500">Mahasiswa</label>
                    <p class="text-gray-800 font-semibold"><?= htmlspecialchars($skripsi_data['mahasiswa_nama']) ?></p>
                    <p class="text-gray-600"><?= htmlspecialchars($skripsi_data['nim']) ?></p>
                </div>
                <div>
                    <label class="font-medium text-gray-500">Judul Skripsi</label>
                    <p class="text-gray-800"><?= htmlspecialchars($skripsi_data['judul']) ?></p>
                </div>
                <div>
                    <label class="font-medium text-gray-500">Pilihan Mahasiswa</label>
                    <ul class="list-disc list-inside text-gray-800">
                        <li><?= htmlspecialchars($skripsi_data['pilihan_1'] ?? 'N/A') ?></li>
                        <li><?= htmlspecialchars($skripsi_data['pilihan_2'] ?? 'N/A') ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="md:col-span-2">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Pilih Pembimbing Final</h3>
            <p class="text-sm text-gray-500 mb-4">Pilih satu dosen dari daftar rekomendasi di bawah ini. Pilihan mahasiswa ditandai dengan warna biru.</p>
            
            <form method="POST" action="">
                <input type="hidden" name="skripsi_id" value="<?= $skripsi_id ?>">
                <div class="space-y-2">
                    <?php if (empty($rekomendasi_list)): ?>
                        <p class="text-center text-gray-500 p-4 border rounded-md">Data rekomendasi untuk skripsi ini tidak ditemukan.</p>
                    <?php else: ?>
                        <?php foreach ($rekomendasi_list as $rekomendasi): 
                            $dosen_id = $rekomendasi['dosen_id'];
                            $is_pilihan_mahasiswa = ($dosen_id == $skripsi_data['pilihan_dospem_1'] || $dosen_id == $skripsi_data['pilihan_dospem_2']);
                            $bg_class = $is_pilihan_mahasiswa ? 'bg-blue-50 border-blue-400' : 'bg-white border-gray-200';
                        ?>
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer transition <?= $bg_class ?>">
                                <input type="radio" name="final_dosen_id" value="<?= $dosen_id ?>" class="h-4 w-4 text-[#114224] border-gray-300 focus:ring-[#114224]">
                                <span class="ml-3 flex-grow text-sm">
                                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($rekomendasi['dosen_nama']) ?></span>
                                    <span class="text-gray-500">(Skor: <?= number_format($rekomendasi['skor'], 2) ?>)</span>
                                </span>
                                <?php if ($is_pilihan_mahasiswa): ?>
                                    <span class="text-xs font-bold text-blue-600">PILIHAN MAHASISWA</span>
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-6 flex space-x-4">
                    <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-[#114224] rounded-md hover:bg-[#0d321b] transition-colors duration-300 disabled:bg-gray-400" <?= empty($rekomendasi_list) ? 'disabled' : '' ?>>
                        Simpan Dosen Pembimbing
                    </button>
                    <a href="dashboard_admin.php?page=rekomendasi" class="w-full text-center px-4 py-3 font-semibold text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors duration-300">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>