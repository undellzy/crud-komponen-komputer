<?php
require_once "config/koneksi.php";
wajib_login();
$error = "";
$kode = "";
$nama = "";
$jenis = "";
$harga = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    if ($kode === '' || $nama === '' || $jenis === '' || $harga === '') $error = "Semua kolom wajib diisi.";
    elseif (!is_numeric($harga) || (float)$harga < 0) $error = "Harga harus berupa angka minimal 0.";
    else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO komponen (kode,nama,jenis,harga) VALUES (?,?,?,?)");
        $harga_num = (float)$harga;
        mysqli_stmt_bind_param($stmt, "sssd", $kode, $nama, $jenis, $harga_num);
        if (mysqli_stmt_execute($stmt)) {
            set_pesan("Komponen berhasil ditambahkan.");
            header("Location: index.php");
            exit;
        }
        $error = mysqli_errno($koneksi) === 1062 ? "Kode komponen sudah digunakan." : "Gagal menyimpan data.";
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Komponen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <main class="container py-5">
        <div class="form-card card border-0 shadow-sm mx-auto">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1">Tambah Komponen</h3>
                <p class="text-secondary mb-4">Masukkan informasi komponen komputer.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="post"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <?php foreach (["kode" => "Kode Komponen", "nama" => "Nama Komponen", "jenis" => "Jenis Komponen", "harga" => "Harga (Rp)"] as $field => $label): ?><div class="mb-3"><label class="form-label"><?= $label ?></label><input class="form-control" name="<?= $field ?>" value="<?= e($$field) ?>" <?= $field === "harga" ? 'type="number" min="0" step="0.01"' : 'type="text" maxlength="100"' ?> required></div><?php endforeach; ?>
                    <button class="btn btn-primary">Simpan</button> <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
                </form>
            </div>
        </div>
    </main>
</body>

</html>