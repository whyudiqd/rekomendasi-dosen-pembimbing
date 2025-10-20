<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $skripsi_id = (int)$_GET['id'];
    $new_status = $_GET['status'];

    if ($new_status == 'diterima' || $new_status == 'ditolak') {
        
        $conn->begin_transaction(); // Mulai transaksi

        try {
            // 1. Update status skripsi
            $stmt_update = $conn->prepare("UPDATE skripsi SET status = ? WHERE id = ?");
            $stmt_update->bind_param("si", $new_status, $skripsi_id);
            $stmt_update->execute();
            $stmt_update->close();

            // 2. Jika status DITERIMA, jalankan logika rekomendasi
            if ($new_status == 'diterima') {
                // Hapus rekomendasi lama jika ada untuk skripsi ini
                $stmt_delete = $conn->prepare("DELETE FROM rekomendasi WHERE skripsi_id = ?");
                $stmt_delete->bind_param("i", $skripsi_id);
                $stmt_delete->execute();
                $stmt_delete->close();
                
                // --- LOGIKA REKOMENDASI (DUMMY) ---
                // Ambil semua dosen
                $dosen_result = $conn->query("SELECT id FROM dosen");
                $dosen_ids = [];
                while ($row = $dosen_result->fetch_assoc()) {
                    $dosen_ids[] = $row['id'];
                }

                if (!empty($dosen_ids)) {
                    // Ambil satu dosen secara acak sebagai rekomendasi teratas
                    $recommended_dosen_id = $dosen_ids[array_rand($dosen_ids)];
                    $dummy_score = rand(80, 99) / 100; // Skor acak

                    // Simpan hasil rekomendasi ke tabel
                    $stmt_insert = $conn->prepare("INSERT INTO rekomendasi (skripsi_id, dosen_id, skor) VALUES (?, ?, ?)");
                    $stmt_insert->bind_param("iid", $skripsi_id, $recommended_dosen_id, $dummy_score);
                    $stmt_insert->execute();
                    $stmt_insert->close();
                }
            }
            
            $conn->commit(); // Konfirmasi semua query berhasil

        } catch (mysqli_sql_exception $exception) {
            $conn->rollback(); // Batalkan semua query jika ada yang gagal
            echo "Error: Gagal memproses permintaan.";
            // throw $exception; // Uncomment untuk debugging
        }
    }
}

// Redirect kembali ke halaman pengajuan
header("Location: dashboard_admin.php?page=skripsi");
exit;
?>