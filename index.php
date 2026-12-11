<?php
require_once "config/koneksi.php";
wajib_login();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT * FROM komponen";
if ($cari !== '') {
    $sql .= " WHERE kode LIKE ? OR nama LIKE ? OR jenis LIKE ?";
}
$sql .= " ORDER BY id DESC";
$stmt = mysqli_prepare($koneksi, $sql);
if ($cari !== '') {
    $keyword = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "sss", $keyword, $keyword, $keyword);
}
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM komponen"))['total'];
$total_harga = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(harga),0) AS total FROM komponen"))['total'];
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Komponen Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container"><a class="navbar-brand fw-bold" href="index.php">PC Component Manager</a>
            <div class="ms-auto d-flex align-items-center gap-3 text-white"><span>Halo, <?= e($_SESSION['nama']) ?></span><a class="btn btn-light btn-sm" href="logout.php">Logout</a></div>
        </div>
    </nav>
    <main class="container py-4 py-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-primary fw-semibold mb-1">DASHBOARD</p>
                <h2 class="fw-bold mb-1">Data Komponen Komputer</h2>
                <p class="text-secondary mb-0">Kelola inventaris komponen komputer.</p>
            </div><a href="tambah.php" class="btn btn-primary">+ Tambah Komponen</a>
        </div>
        <?php if ($flash): ?><div class="alert alert-<?= e($flash['jenis']) ?> alert-dismissible fade show"><?= e($flash['pesan']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="text-secondary">Jumlah Komponen</div>
                    <div class="stat-number"><?= e($jumlah) ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="text-secondary">Total Nilai Harga</div>
                    <div class="stat-number">Rp <?= number_format((float)$total_harga, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
        <form class="row g-2 mb-3" method="get">
            <div class="col-sm-10"><input class="form-control" name="cari" placeholder="Cari kode, nama, atau jenis komponen..." value="<?= e($cari) ?>"></div>
            <div class="col-sm-2 d-grid"><button class="btn btn-outline-primary">Cari</button></div>
        </form>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Nama Komponen</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            if (mysqli_num_rows($data) > 0): while ($row = mysqli_fetch_assoc($data)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="badge text-bg-light"><?= e($row['kode']) ?></span></td>
                                        <td class="fw-semibold"><?= e($row['nama']) ?></td>
                                        <td><?= e($row['jenis']) ?></td>
                                        <td>Rp <?= number_format((float)$row['harga'], 0, ',', '.') ?></td>
                                        <td class="text-nowrap"><a class="btn btn-sm btn-warning" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                                            <form class="d-inline" method="post" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus komponen ini?')"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-danger">Hapus</button></form>
                                        </td>
                                    </tr>
                                <?php endwhile;
                            else: ?><tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Data komponen belum ditemukan.</td>
                                </tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="small text-secondary">Menampilkan data komponen komputer.</div>
            </div>
        </div>
        <footer class="text-center text-secondary small mt-4">Tugas Akhir CRUD • PHP Native & MySQL</footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>