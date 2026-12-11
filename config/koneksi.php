<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "db_komponen_komputer";

$koneksi = mysqli_connect($host, $user, $password, $database);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function wajib_login()
{
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function set_pesan($pesan, $jenis = "success")
{
    $_SESSION['flash'] = ["pesan" => $pesan, "jenis" => $jenis];
}

function buat_csrf()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function cek_csrf()
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit("Permintaan tidak valid. Silakan kembali dan coba lagi.");
    }
}

buat_csrf();
