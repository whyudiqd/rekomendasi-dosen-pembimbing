<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['admin_id'])) header("Location: login_admin.php");

$id = $_GET['id'];
$sql = "DELETE FROM dosen WHERE id=$id";
$conn->query($sql);

header("Location: dashboard_admin.php");
exit;
?>
