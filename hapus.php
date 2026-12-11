<?php
require_once "config/koneksi.php";
wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}
cek_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID tidak valid.", "danger");
    header("Location: index.php");
    exit;
}
$stmt = mysqli_prepare($koneksi, "DELETE FROM komponen WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) set_pesan("Data komponen berhasil dihapus.");
else set_pesan("Data tidak ditemukan atau gagal dihapus.", "danger");
mysqli_stmt_close($stmt);
header("Location: index.php");
exit;
