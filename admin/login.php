
<?php
session_start();
require '../config/koneksi.php';

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = mysqli_prepare(
        $conn,
        "SELECT id, nama_lengkap, username, password
        FROM admin
        WHERE username = ?"
    );

    mysqli_stmt_bind_param($sql, 's', $username);
    mysqli_stmt_execute($sql);

    $hasil = mysqli_stmt_get_result($sql);
    $data = mysqli_fetch_assoc($hasil);

    if ($data) {

        if (password_verify($password, $data['password'])) {

            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['nama_admin'] = $data['nama_lengkap'];

            header('Location: dashboard.php');
            exit;
        }
    }

    $error = 'Username atau password salah.';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin AGZ</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body class="login-page">

    <form class="login-card" method="post">

        <h1>AGZ Admin</h1>

        <p>
            Masuk ke panel pengelolaan Warung Makan AGZ.
        </p>

        <?php if ($error): ?>
            <div class="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit" class="btn">
            Login
        </button>

        <small>Login awal: admin / password</small>

    </form>

</body>
</html>
