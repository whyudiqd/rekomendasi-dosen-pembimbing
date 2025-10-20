<?php
// 1. Logika Pagination
$records_per_page = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $records_per_page;

// 2. Hitung total data
$total_res = $conn->query("SELECT COUNT(*) as total FROM mahasiswa");
$total_records = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// 3. Modifikasi query utama
$sql = "SELECT * FROM mahasiswa ORDER BY nama ASC LIMIT $records_per_page OFFSET $offset";
$result = $conn->query($sql);
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Manajemen Mahasiswa</h2>
        <a href="tambah_mahasiswa.php" class="px-4 py-2 bg-[#114224] text-white rounded-lg font-semibold hover:bg-[#0d321b] transition-colors duration-200 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah Mahasiswa
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prodi</th>
                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-gray-900"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($row['nim']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($row['username']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($row['prodi']) ?></td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="edit_mahasiswa.php?id=<?= $row['id'] ?>" class="px-3 py-1 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors">Edit</a>
                                <a href="hapus_mahasiswa.php?id=<?= $row['id'] ?>" class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">Tidak ada data mahasiswa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php
    // 4. Panggil file pagination
    include __DIR__ . '/../pagination_links.php'; 
    ?>
</div>