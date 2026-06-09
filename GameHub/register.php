<?php

require_once __DIR__ . '/backend/config.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $check = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'
        OR email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {
        echo "Username atau Email sudah digunakan";
    } else {
        $password = password_hash(
            $_POST['password'],
            PASSWORD_DEFAULT
        );
        $query = mysqli_query(
            $conn,
            "INSERT INTO users
            (username,email,password, role)
            VALUES
            ('$username','$email','$password', 'user')"
        );

        if ($query) {
            echo "Registrasi berhasil";
        } else {
            echo "Registrasi gagal";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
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

            <a href="login.php" class="login-btn">
                Login
            </a>

        </div>

    </header>

    <!-- AUTH PAGE -->
    <section class="auth-page">

        <div class="auth-card fade-in">

            <!-- TITLE -->
            <div class="auth-title">

                <h1>
                    Create Account
                </h1>

                <p>
                    Join GameHub and discover
                    your next favorite game.
                </p>

            </div>

            <!-- FORM -->
            <form method="POST" class="auth-form">

                <input
                    type="text"
                    name="username"
                    placeholder="Enter your username"
                    required>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    required>

                <input
                    type="password"
                    name="password"
                    placeholder="Create your password"
                    required>

                <button
                    type="submit"
                    name="register"
                    class="auth-btn">

                    Create Account

                </button>

            </form>

            <!-- FOOTER -->
            <div class="auth-footer">

                Sudah punya akun?

                <a href="login.php">
                    Login
                </a>

            </div>

        </div>

    </section>

    <script src="js/user/script.js"></script>

</body>


</html>