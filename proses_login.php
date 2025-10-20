<?php
session_start();
include "koneksi.php";

header('Content-Type: application/json');
$response = ['status' => 'error', 'message' => 'Terjadi kesalahan yang tidak diketahui.'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['login_identifier']) || empty($_POST['password']) || empty($_POST['role'])) {
        $response['message'] = 'Semua field harus diisi.';
        echo json_encode($response);
        exit;
    }

    $identifier = $_POST['login_identifier']; // Ini bisa berisi NIM atau Username
    $password   = $_POST['password'];
    $role       = $_POST['role'];

    $table      = '';
    $column     = ''; // Kolom yang digunakan untuk mencari (nim atau username)
    $redirect   = '';
    $session_id_name   = '';
    $session_name_name = '';
    $name_column       = '';

    if ($role == "mahasiswa") {
        $table      = "mahasiswa";
        $column     = "nim"; // Mahasiswa login dengan NIM
        $redirect   = "dashboard_mahasiswa.php";
        $session_id_name   = "mahasiswa_id";
        $session_name_name = "nama";
        $name_column       = "nama";
    } elseif ($role == "admin") {
        $table      = "admin";
        $column     = "username"; // Admin login dengan username
        $redirect   = "dashboard_admin.php";
        $session_id_name   = "admin_id";
        $session_name_name = "username";
        $name_column       = "username";
    } else {
        $response['message'] = 'Role tidak valid.';
        echo json_encode($response);
        exit;
    }

    // --- MENGGUNAKAN PREPARED STATEMENTS UNTUK KEAMANAN ---
    $sql = "SELECT id, $name_column, password FROM $table WHERE $column = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        $response['message'] = 'Gagal mempersiapkan statement SQL.';
        echo json_encode($response);
        exit;
    }
    
    $stmt->bind_param("s", $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($password, $row['password'])) {
            $_SESSION[$session_id_name] = $row['id'];
            $_SESSION[$session_name_name] = $row[$name_column];
            
            $response['status'] = 'success';
            $response['message'] = 'Login berhasil!';
            $response['redirect'] = $redirect;
        } else {
            $response['message'] = 'Password yang Anda masukkan salah.';
        }
    } else {
        // Pesan error dinamis berdasarkan role
        $identifier_name = ($role == 'mahasiswa') ? 'NIM' : 'Username';
        $response['message'] = "$identifier_name tidak ditemukan.";
    }

    $stmt->close();
} else {
    $response['message'] = 'Metode request tidak valid.';
}

$conn->close();
echo json_encode($response);
?>