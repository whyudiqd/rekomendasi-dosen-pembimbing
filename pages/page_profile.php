<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Diasumsikan koneksi.php sudah di-include oleh dashboard_admin.php

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin) {
    echo "<div class='p-4 text-sm rounded-lg bg-red-100 text-red-700'>Data admin tidak ditemukan.</div>";
    exit();
}

$feedback = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    
    // Hanya update password jika field diisi
    $sql_password = "";
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql_password = ", password = ?";
    }

    $foto = $admin['foto'] ?? "profil.jpg";
    if (!empty($_FILES['foto']['name'])) {
        $foto_name = time() . "_" . basename($_FILES['foto']['name']);
        $target = __DIR__ . "/../assets/images/admin/" . $foto_name;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $foto = $foto_name;
        } else {
            $feedback = ['type' => 'error', 'message' => 'Upload foto gagal.'];
        }
    }

    if (!$feedback) {
        $sql = "UPDATE admin SET nama=?, username=?, foto=? {$sql_password} WHERE id=?";
        $stmt = $conn->prepare($sql);
        if (!empty($_POST['password'])) {
            $stmt->bind_param("ssssi", $nama, $username, $foto, $password, $admin['id']);
        } else {
            $stmt->bind_param("sssi", $nama, $username, $foto, $admin['id']);
        }

        if ($stmt->execute()) {
            $_SESSION['username'] = $username;
            $feedback = ['type' => 'success', 'message' => 'Profil berhasil diperbarui. Halaman akan dimuat ulang.'];
            header("refresh:2;url=dashboard_admin.php?page=profile");
        } else {
            $feedback = ['type' => 'error', 'message' => 'Gagal memperbarui profil.'];
        }
    }
}
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Profil</h2>

    <?php if ($feedback): ?>
        <div class="p-4 mb-4 text-sm rounded-lg <?= $feedback['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
            <?= $feedback['message'] ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 flex flex-col items-center">
            <img id="preview" src="assets/images/admin/<?= htmlspecialchars($admin['foto'] ?? 'profil.jpg') ?>" alt="Foto Admin" class="w-40 h-40 rounded-full object-cover border-4 border-gray-200">
            <label for="foto" class="mt-4 cursor-pointer px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-lg hover:bg-gray-300">
                Ganti Foto
            </label>
            <input type="file" name="foto" id="foto" class="hidden" onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
            <p class="text-xs text-gray-500 mt-2">JPG, PNG, atau GIF. Maks 2MB.</p>
        </div>

        <div class="md:col-span-2 space-y-4">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="nama" id="nama" class="w-full px-4 py-2 mt-1 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224]" value="<?= htmlspecialchars($admin['nama'] ?? '') ?>" required>
            </div>
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" id="username" class="w-full px-4 py-2 mt-1 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224]" value="<?= htmlspecialchars($admin['username'] ?? '') ?>" required>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" name="password" id="password" class="w-full px-4 py-2 mt-1 text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#114224]" placeholder="Kosongkan jika tidak diganti">
            </div>
            <div class="pt-2">
                <button type="submit" class="w-full px-4 py-3 font-semibold text-white bg-[#114224] rounded-md hover:bg-[#0d321b] transition-colors duration-300">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>