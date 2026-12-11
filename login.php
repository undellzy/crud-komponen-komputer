<?php
require_once "config/koneksi.php";
if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($koneksi, "SELECT id, username, password, nama FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: index.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Komponen Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-bg">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card login-card shadow border-0">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-icon">PC</div>
                    <h3 class="fw-bold mt-3">Komponen Komputer</h3>
                    <p class="text-secondary">Silakan masuk ke akun admin</p>
                </div>
                <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <div class="mb-3"><label class="form-label">Username</label><input class="form-control form-control-lg" name="username" required autofocus></div>
                    <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control form-control-lg" name="password" required></div>
                    <button class="btn btn-primary btn-lg w-100">Masuk</button>
                </form>
                <p class="small text-secondary text-center mt-3 mb-0">Akun awal: admin / password</p>
            </div>
        </div>
    </main>
</body>

</html>