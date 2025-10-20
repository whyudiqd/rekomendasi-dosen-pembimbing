<?php
// Logika Pagination
$records_per_page = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $records_per_page;

// Hitung total data HANYA untuk yang statusnya 'pending'
$total_res = $conn->query("SELECT COUNT(*) as total FROM skripsi WHERE status = 'pending'");
$total_records = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Query utama HANYA mengambil skripsi dengan status 'pending'
$query = "SELECT s.id, s.judul, s.kata_kunci, m.nama AS mahasiswa_nama, m.nim 
          FROM skripsi s
          JOIN mahasiswa m ON s.mahasiswa_id = m.id
          WHERE s.status = 'pending'
          ORDER BY s.id DESC
          LIMIT $records_per_page OFFSET $offset";
$result = mysqli_query($conn, $query);
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Pengajuan Judul Skripsi (Menunggu Persetujuan)</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Skripsi</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kata Kunci</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody id="skripsi-table-body" class="divide-y divide-gray-200">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500 align-top"><?= htmlspecialchars($row['nim']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-gray-800 align-top"><?= htmlspecialchars($row['mahasiswa_nama']) ?></td>
                            <td class="py-4 px-6 text-sm font-medium text-gray-900 align-top"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="py-4 px-6 text-sm text-gray-500 align-top" style="max-width: 300px;">
                                <div>
                                    <p class="keyword-text line-clamp-2"><?= htmlspecialchars($row['kata_kunci']) ?></p>
                                    <button class="toggle-keywords text-blue-600 hover:underline text-xs font-semibold mt-1">Lihat Detail</button>
                                </div>
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium space-x-2 align-top">
                                <a href="update_skripsi_status.php?id=<?= $row['id'] ?>&status=diterima" class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors text-xs" onclick="return confirm('Anda yakin ingin MENERIMA pengajuan ini?')">Terima</a>
                                <a href="update_skripsi_status.php?id=<?= $row['id'] ?>&status=ditolak" class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors text-xs" onclick="return confirm('Anda yakin ingin MENOLAK pengajuan ini?')">Tolak</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">Tidak ada pengajuan skripsi baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include __DIR__ . '/../pagination_links.php'; ?>
</div>

<script>
// Script untuk "Lihat Detail" (tidak berubah)
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.getElementById('skripsi-table-body');
    if (tableBody) {
        tableBody.addEventListener('click', function(event) {
            if (event.target.classList.contains('toggle-keywords')) {
                const button = event.target;
                const textElement = button.previousElementSibling;
                if (textElement && textElement.classList.contains('keyword-text')) {
                    textElement.classList.toggle('line-clamp-2');
                    button.textContent = textElement.classList.contains('line-clamp-2') ? 'Lihat Detail' : 'Sembunyikan';
                }
            }
        });
    }
});
</script>