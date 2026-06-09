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

                <a href="users.php">
                    Kelola User
                </a>

                <a href="comments.php">
                    Komentar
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

            <div class="admin-header">

                <div>

                    <h1>
                        Dashboard Admin
                    </h1>

                    <p>
                        Kelola seluruh data GameHub
                    </p>

                </div>

                <div class="admin-user">

                    <div class="admin-avatar">
                        A
                    </div>

                    <span>
                        Admin
                    </span>

                </div>

            </div>

            <!-- STATS CONTAINER -->
            <div class="stats-container">

                <div class="stat-card">

                    <div class="stat-icon">
                        🎮
                    </div>

                    <h3>Total Games</h3>

                    <p><?php echo $totalGames; ?></p>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">
                        👤
                    </div>

                    <h3>Total Users</h3>

                    <p><?php echo $totalUsers; ?></p>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">
                        💬
                    </div>

                    <h3>Total Comments</h3>

                    <p><?php echo $totalComments; ?></p>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">
                        ❤️
                    </div>

                    <h3>Total Favorites</h3>

                    <p><?php echo $totalFavorites; ?></p>

                </div>

            </div>
            <!-- QUICK ACTIONS -->
            <div class="quick-actions">

                <a href="add_game.php" class="quick-card">

                    <div class="quick-icon">
                        🎮
                    </div>

                    <h3>Tambah Game</h3>

                    <p>
                        Tambahkan game baru ke GameHub
                    </p>

                </a>

                <a href="users.php" class="quick-card">

                    <div class="quick-icon">
                        👥
                    </div>

                    <h3>Kelola User</h3>

                    <p>
                        Lihat seluruh pengguna
                    </p>

                </a>

                <a href="comments.php" class="quick-card">

                    <div class="quick-icon">
                        💬
                    </div>

                    <h3>Komentar</h3>

                    <p>
                        Kelola komentar pengguna
                    </p>

                </a>

            </div>

            <!-- CONTENT BOX -->
            <div class="detail-box">

                <div class="admin-content">

                    <?php
                    $search = isset($_GET['search'])
                        ? trim($_GET['search'])
                        : '';

                    if ($search != '') {
                        $query = mysqli_query(
                            $conn,
                            "SELECT * FROM games
                            WHERE title LIKE '%$search%'
                            OR genre LIKE '%$search%'
                            OR developer LIKE '%$search%'
                            ORDER BY id DESC"
                        );
                    } else {

                        $query = mysqli_query(
                            $conn,
                            "SELECT * FROM games
                            ORDER BY id DESC"
                        );
                    }
                    ?>

                    <div class="admin-topbar">

                        <h2>
                            Daftar Game
                        </h2>
                    </div>

                    <form class="admin-search" method="GET">

                        <input
                            type="text"
                            name="search"
                            placeholder="Cari judul, genre, developer..."
                            value="<?php echo htmlspecialchars($search); ?>">

                        <button type="submit">
                            Cari
                        </button>

                        <a href="index.php" class="reset-btn">
                            Reset
                        </a>

                    </form>

                    <?php if (isset($_GET['hapus'])) : ?>

                        <div class="success-message">
                            Game berhasil dihapus!
                        </div>

                    <?php endif; ?>

                    <div class="table-wrapper">

                        <table class="admin-table">

                            <thead>
                                <tr>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Genre</th>
                                    <th>Developer</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($row = mysqli_fetch_assoc($query)) : ?>

                                    <tr>

                                        <td>
                                            <img
                                                src="../images/<?php echo $row['image']; ?>"
                                                class="table-cover">
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['title']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['genre']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['developer']); ?>
                                        </td>

                                        <td>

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

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <script src="../js/admin/admin.js"></script>

</body>

</html>