<?php

include '../config/database.php';


// Cegah SQL Injection
if (isset($_POST['login'])) {
    $user = query_safe($_POST['username']);
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user' AND role = 'admin'");
    if (mysqli_num_rows($res) === 1) {
        $row = mysqli_fetch_assoc($res);
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_nama'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Admin - Suling Kitchen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="glass-card p-5" style="width: 400px;" data-aos="zoom-in">
        <h3 class="text-center fw-bold text-gradient mb-4">ADMIN LOGIN</h3>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-0 text-white small">Username/Password Salah!</div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="small text-secondary">Username</label>
                <input type="text" name="username" class="form-control bg-dark border-secondary text-white shadow-none" required>
            </div>
            <div class="mb-4">
                <label class="small text-secondary">Password</label>
                <input type="password" name="password" class="form-control bg-dark border-secondary text-white shadow-none" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary-glass w-100 py-2">MASUK</button>
        </form>
    </div>
</body>
</html>