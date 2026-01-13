<?php
session_start();
include 'config/database.php';

if (isset($_POST['login'])) {
    $user = query_safe($_POST['username']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($pass, $row['password'])) {
            // Set Session
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                $_SESSION['admin_logged'] = true;
                header("Location: admin/index.php");
            } else {
                header("Location: index.php"); // Ke Landing Page
            }
            exit;
        }
    }
    $error = "Username atau Password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Suling Kitchen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #0f172a; color: white; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .glass-card { background: rgba(255, 255, 255, 0.03) !important; border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(10px); border-radius: 20px; width: 400px; padding: 40px; }
        .form-control { background: rgba(15, 23, 42, 0.5) !important; border: 1px solid rgba(255, 255, 255, 0.1); color: white !important; }
        .text-gradient { background: linear-gradient(45deg, #38bdf8, #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body>
    <div class="glass-card shadow-lg">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Welcome <span class="text-gradient">Back</span></h3>
            <p class="text-secondary small">Login untuk akses Suling Kitchen.</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-0 text-danger small"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="small text-secondary mb-2">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="small text-secondary mb-2">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary-glass w-100 py-2 mb-3">Masuk</button>
            <p class="text-center small text-secondary">Belum punya akun? <a href="register.php" class="text-info text-decoration-none">Daftar</a></p>
        </form>
    </div>
</body>
</html>