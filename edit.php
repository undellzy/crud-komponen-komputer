<?php
require_once "config/koneksi.php";
wajib_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_pesan("ID tidak valid.", "danger");
    header("Location: index.php");
    exit;
}
$stmt = mysqli_prepare($koneksi, "SELECT * FROM komponen WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$row) {
    set_pesan("Data tidak ditemukan.", "danger");
    header("Location: index.php");
    exit;
}
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    if ($kode === '' || $nama === '' || $jenis === '' || $harga === '') $error = "Semua kolom wajib diisi.";
    elseif (!is_numeric($harga) || (float)$harga < 0) $error = "Harga harus berupa angka minimal 0.";
    else {
        $harga_num = (float)$harga;
        $stmt = mysqli_prepare($koneksi, "UPDATE komponen SET kode=?,nama=?,jenis=?,harga=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssdi", $kode, $nama, $jenis, $harga_num, $id);
        if (mysqli_stmt_execute($stmt)) {
            set_pesan("Data komponen berhasil diperbarui.");
            header("Location: index.php");
            exit;
        }
        $error = mysqli_errno($koneksi) === 1062 ? "Kode komponen sudah digunakan." : "Gagal memperbarui data.";
        mysqli_stmt_close($stmt);
    }
    $row = array_merge($row, ["kode" => $kode, "nama" => $nama, "jenis" => $jenis, "harga" => $harga]);
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Komponen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <main class="container py-5">
        <div class="form-card card border-0 shadow-sm mx-auto">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1">Edit Komponen</h3>
                <p class="text-secondary mb-4">Perbarui informasi komponen komputer.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="post"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <div class="mb-3"><label class="form-label">Kode Komponen</label><input class="form-control" name="kode" maxlength="30" value="<?= e($row['kode']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Nama Komponen</label><input class="form-control" name="nama" maxlength="100" value="<?= e($row['nama']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Jenis Komponen</label><input class="form-control" name="jenis" maxlength="60" value="<?= e($row['jenis']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Harga (Rp)</label><input type="number" min="0" step="0.01" class="form-control" name="harga" value="<?= e($row['harga']) ?>" required></div>
                    <button class="btn btn-primary">Simpan Perubahan</button> <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
                </form>
            </div>
        </div>
    </main>
</body>

</html>