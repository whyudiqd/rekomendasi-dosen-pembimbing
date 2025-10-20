<?php
// Ambil data skripsi dan statusnya untuk mahasiswa yang sedang login
$query = "
    SELECT 
        s.judul, s.status,
        d1.nama as pilihan_1,
        d2.nama as pilihan_2,
        dfinal.nama as final_dospem
    FROM skripsi s
    LEFT JOIN dosen d1 ON s.pilihan_dospem_1 = d1.id
    LEFT JOIN dosen d2 ON s.pilihan_dospem_2 = d2.id
    LEFT JOIN dosen dfinal ON s.final_dosen_id = dfinal.id
    WHERE s.mahasiswa_id = ?
    ORDER BY s.id DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $mahasiswa_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Pengajuan Skripsi Anda</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Judul Skripsi</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Pilihan Dosen</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase">Dosen Final</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="py-4 px-6 text-sm font-medium text-gray-900"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <?php
                                $status_text = ucfirst($row['status']);
                                $status_class = 'bg-yellow-100 text-yellow-800'; // Pending
                                if ($row['status'] == 'diterima') $status_class = 'bg-green-100 text-green-800';
                                if ($row['status'] == 'ditolak') $status_class = 'bg-red-100 text-red-800';
                                echo "<span class='px-2 inline-flex text-xs leading-5 font-semibold rounded-full {$status_class}'>{$status_text}</span>";
                                ?>
                            </td>
                            <td class="py-4 px-6 text-sm text-gray-500">
                                1. <?= htmlspecialchars($row['pilihan_1'] ?? 'N/A') ?><br>
                                2. <?= htmlspecialchars($row['pilihan_2'] ?? 'N/A') ?>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold text-gray-700">
                                <?= htmlspecialchars($row['final_dospem'] ?? 'Belum Ditetapkan') ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center py-4 text-gray-500">Anda belum pernah membuat pengajuan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>