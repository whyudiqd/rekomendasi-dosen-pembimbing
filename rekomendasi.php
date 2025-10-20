<?php
header('Content-Type: application/json');
include "koneksi.php";
session_start();

$input = json_decode(file_get_contents("php://input"), true);
$mahasiswa_id = $input['mahasiswa_id'] ?? $_SESSION['mahasiswa_id'];
$judul = $input['judul'];
$abstrak = $input['abstrak']; // Kata kunci disimpan di sini

// 1. Simpan data skripsi ke tabel dengan status 'pending'
$stmt = $conn->prepare("INSERT INTO skripsi (judul, kata_kunci, mahasiswa_id, status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("ssi", $judul, $abstrak, $mahasiswa_id);
$stmt->execute();
$new_skripsi_id = $conn->insert_id; // Ambil ID skripsi yang baru dibuat
$stmt->close();

// 2. Logika Rekomendasi (Dummy)
// Ambil data dosen termasuk bidang_keahlian (kolom di DB: bidang_keahlian)
$sql_dosen = "SELECT id, nama, bidang_keahlian FROM dosen ORDER BY id ASC"; // urutan dasar deterministik
$result = $conn->query($sql_dosen);

// Fungsi preprocessing sederhana: lower, hapus non-alnum, pecah kata, hapus kata sangat pendek
function preprocess_tokens($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
    $parts = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
    $tokens = [];
    foreach ($parts as $p) {
        if (strlen($p) > 2) { // buang kata 1-2 karakter
            $tokens[] = $p;
        }
    }
    // return unique tokens untuk mengurangi bobot kata berulang
    return array_values(array_unique($tokens));
}

$input_text = trim($judul . ' ' . $abstrak);
$input_tokens = preprocess_tokens($input_text);
$input_count = count($input_tokens);

$rekomendasi = [];
while($row = $result->fetch_assoc()) {
    $keahlian = $row['bidang_keahlian'] ?? '';
    $d_tokens = preprocess_tokens($keahlian);

    // Hitung overlap token sebagai skor sederhana (deterministik)
    $common = 0;
    if ($input_count > 0 && count($d_tokens) > 0) {
        $common = count(array_intersect($input_tokens, $d_tokens));
        $skor = $common / $input_count; // proporsi kata input yang cocok
    } else {
        $skor = 0.0;
    }

    $rekomendasi[] = [
        "dosen_id" => (int)$row['id'],
        "nama_dosen" => $row['nama'],
        "skor" => round((float)$skor, 4)
    ];
}

// Urutkan stabil: primary = skor desc, secondary = dosen_id asc
usort($rekomendasi, function($a, $b) {
    if ($b['skor'] == $a['skor']) {
        return $a['dosen_id'] <=> $b['dosen_id'];
    }
    return $b['skor'] <=> $a['skor'];
});

// 3. Kembalikan hasil dalam format JSON
echo json_encode([
    'skripsi_id' => $new_skripsi_id,
    'recommendations' => $rekomendasi
]);
?>