<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

$totalGames = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM games"));
$totalUsers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$totalComments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM comments"));
$totalFavorites = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM favorites"));
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/admin/admin-style.css">
</head>

<body>

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <div class="admin-logo">
                GAME<span>HUB</span>
            </div>

            <div class="admin-menu">

                <a href="index.php" class="active">
                    Dashboard
                </a>

                <a href="add_game.php">
                    Tambah Game
                </a>

                <a href="../index.php">
                    Home
                </a>

                <a href="../logout.php">
                    Logout
                </a>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">

            <h1>
                Dashboard Admin
            </h1>

            <!-- STATS -->
            <div class="stats-container">

                <div class="stat-card">
                    <h3>Total Games</h3>
                    <p>
                        <?php echo $totalGames; ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Total Users</h3>
                    <p>
                        <?php echo $totalUsers; ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Total Comments</h3>
                    <p>
                        <?php echo $totalComments; ?>
                    </p>
                </div>

                <div class="stat-card">
                    <h3>Total Favorites</h3>
                    <p>
                        <?php echo $totalFavorites; ?>
                    </p>
                </div>

            </div>

            <!-- CONTENT BOX -->
            <div class="detail-box">

                <div class="admin-content">

                    <?php
                    $query = mysqli_query(
                        $conn,
                        "SELECT * FROM games
                        ORDER BY id DESC"
                    );
                    ?>

                    <div class="admin-topbar">

                        <h2>
                            Daftar Game
                        </h2>

                    </div>

                    <?php if (isset($_GET['hapus'])) : ?>

                        <div class="success-message">
                            Game berhasil dihapus!
                        </div>

                    <?php endif; ?>

                    <div class="game-container">

                        <?php
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>

                            <div class="game-card">

                                <img
                                    src="../images/<?php echo $row['image']; ?>">

                                <div class="game-info">

                                    <h2>
                                        <?php echo $row['title']; ?>
                                    </h2>

                                    <p>
                                        <?php echo $row['genre']; ?>
                                    </p>

                                    <a
                                        href="edit_game.php?id=<?php echo $row['id']; ?>"
                                        class="btn">
                                        Edit
                                    </a>

                                    <a
                                        href="delete_game.php?id=<?php echo $row['id']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus game ini?');">
                                        Hapus
                                    </a>

                                </div>

                            </div>

                        <?php
                        }
                        ?>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <script src="../js/admin/admin.js"></script>

</body>

</html>