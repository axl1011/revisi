<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // 🔥 Redirect berdasarkan role
        if($data['role'] == 'admin'){
            header("Location: dashboard_admin.php");
        } else {
            header("Location: dashboard_user.php");
        }
        exit;

    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>

<div class="login-container">

    <!-- 🔥 LOGO -->
    <div class="logo-box">
        <img src="src/logo.png" alt="Logo Sekolah">
    </div>

    <h2>Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" class="login-form">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <!-- 🔗 Tambahan register -->
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>

</body>
</html>