<?php

session_start();

require_once __DIR__ . '/backend/config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    $user = mysqli_fetch_assoc($query);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "Password salah";
        }
    } else {
        echo "Email tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/user/style.css">
</head>

<body>
    <!-- NAVBAR -->
    <header class="navbar">
        <div class="nav-left">
            <a href="index.php" class="logo">
                GAME<span>HUB</span>
            </a>
        </div>
        <div class="nav-right">
            <a href="index.php" class="login-btn">
                Kembali ke Home
            </a>
        </div>
    </header>
    <!-- AUTH PAGE -->
    <section class="auth-page">
        <div class="auth-card fade-in">
            <!-- TITLE -->
            <div class="auth-title">
                <h1>
                    Welcome
                </h1>
                <p>
                    Login to continue exploring
                    your favorite games.
                </p>
            </div>
            <!-- FORM -->
            <form method="POST" class="auth-form">
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required>
                <button
                    type="submit"
                    name="login"
                    class="auth-btn">
                    Login Now
                </button>
            </form>
            <!-- FOOTER -->
            <div class="auth-footer">
                Belum punya akun?
                <a href="register.php">
                    Register
                </a>
            </div>
        </div>
    </section>
    <script src="js/user/script.js"></script>
</body>

</html>