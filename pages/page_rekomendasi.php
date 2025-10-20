<?php
// Logika Filter
$filter_status = $_GET['filter'] ?? 'semua';
$where_clause = "";
if ($filter_status == 'diterima') {
    $where_clause = "WHERE s.status = 'diterima'";
} elseif ($filter_status == 'ditolak') {
    $where_clause = "WHERE s.status = 'ditolak'";
} else {
    $where_clause = "WHERE s.status IN ('diterima', 'ditolak')";
}

// Logika Pagination
$records_per_page = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $records_per_page;

// Hitung total data berdasarkan filter
$total_sql = "SELECT COUNT(*) as total FROM skripsi s $where_clause";
$total_records = $conn->query($total_sql)->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Query utama yang sudah diperbaiki
$query = "
    SELECT 
        s.id, s.judul, s.status, 
        m.nama AS mahasiswa_nama, m.nim, 
        d1.nama as pilihan_1,
        d2.nama as pilihan_2,
        dfinal.nama as final_dospem
    FROM skripsi s
    JOIN mahasiswa m ON s.mahasiswa_id = m.id
    LEFT JOIN dosen d1 ON s.pilihan_dospem_1 = d1.id
    LEFT JOIN dosen d2 ON s.pilihan_dospem_2 = d2.id
    LEFT JOIN dosen dfinal ON s.final_dosen_id = dfinal.id
    $where_clause
    ORDER BY s.id DESC
    LIMIT $records_per_page OFFSET $offset
";
$result = $conn->query($query);
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Mahasiswa</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Judul Skripsi</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Pilihan Mahasiswa</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Dosen Final</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="py-4 px-6 align-top">
                                <div class="font-medium text-sm text-gray-900"><?= htmlspecialchars($row['mahasiswa_nama']) ?></div>
                                <div class="text-sm text-gray-500"><?= htmlspecialchars($row['nim']) ?></div>
                            </td>
                            <td class="py-4 px-6 text-sm align-top"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="py-4 px-6 text-sm text-gray-500 align-top">
                                <?php if($row['status'] == 'diterima'): ?>
                                    1. <?= htmlspecialchars($row['pilihan_1'] ?? 'N/A') ?><br>
                                    2. <?= htmlspecialchars($row['pilihan_2'] ?? 'N/A') ?>
                                <?php else: ?>
                                    <span class='italic text-gray-400'>Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold align-top">
                                <?php if($row['final_dospem']): ?>
                                    <span class="text-green-700"><?= htmlspecialchars($row['final_dospem']) ?></span>
                                <?php else: ?>
                                    <span class="text-yellow-700 italic">Belum Ditetapkan</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-center align-top">
                                <?php if($row['status'] == 'diterima'): ?>
                                    <?php if($row['final_dospem']): ?>
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                            Selesai
                                        </span>
                                    <?php else: ?>
                                        <a href="atur_pembimbing.php?id=<?= $row['id'] ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors whitespace-nowrap">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            Atur
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-gray-500">Tidak ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include __DIR__ . '/../pagination_links.php'; ?>
</div>