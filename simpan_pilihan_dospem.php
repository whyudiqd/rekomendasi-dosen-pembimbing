<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['mahasiswa_id'])) {
    die("Akses ditolak.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $skripsi_id = $_POST['skripsi_id'] ?? null;
    $dosen_pilihan = $_POST['dosen_pilihan'] ?? [];

    if ($skripsi_id && count($dosen_pilihan) == 2) {
        $pilihan1 = $dosen_pilihan[0];
        $pilihan2 = $dosen_pilihan[1];

        $stmt = $conn->prepare("UPDATE skripsi SET pilihan_dospem_1 = ?, pilihan_dospem_2 = ? WHERE id = ? AND mahasiswa_id = ?");
        $stmt->bind_param("iiii", $pilihan1, $pilihan2, $skripsi_id, $_SESSION['mahasiswa_id']);
        
        if ($stmt->execute()) {
            // Berhasil, arahkan ke halaman status
            header("Location: dashboard_mahasiswa.php?page=status_pengajuan");
            exit;
        } else {
            echo "Gagal menyimpan pilihan.";
        }
    } else {
        echo "Data tidak valid. Pastikan Anda memilih 2 dosen.";
    }
}
?>