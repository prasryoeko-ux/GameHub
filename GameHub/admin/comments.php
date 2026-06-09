<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

$query = mysqli_query(
    $conn,
    "SELECT
        comments.*,
        users.username,
        games.title
    FROM comments
    JOIN users ON comments.user_id = users.id
    JOIN games ON comments.game_id = games.id
    ORDER BY comments.id DESC"
);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Kelola Komentar</title>

    <link rel="stylesheet"
        href="../css/admin/admin-style.css">

</head>

<body>

    <div class="admin-layout">

        <aside class="admin-sidebar">

            <div class="admin-logo">
                GAME<span>HUB</span>
            </div>

            <div class="admin-menu">

                <a href="index.php">
                    Dashboard
                </a>

                <a href="users.php">
                    Kelola User
                </a>

                <a href="comments.php" class="active">
                    Komentar
                </a>

                <a href="add_game.php">
                    Tambah Game
                </a>

                <a href="../logout.php">
                    Logout
                </a>

            </div>

        </aside>

        <main class="admin-main">

            <div class="detail-box">

                <div class="admin-topbar">

                    <h2>
                        Daftar Komentar
                    </h2>

                </div>

                <?php if (isset($_GET['hapus'])) : ?>

                    <div class="success-message">
                        Komentar berhasil dihapus.
                    </div>

                <?php endif; ?>

                <div class="table-wrapper">

                    <table class="admin-table">

                        <thead>

                            <tr>

                                <th>User</th>
                                <th>Game</th>
                                <th>Komentar</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($comment = mysqli_fetch_assoc($query)) : ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($comment['username']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($comment['title']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($comment['comment']); ?>
                                    </td>

                                    <td>
                                        <?php echo $comment['created_at']; ?>
                                    </td>

                                    <td>

                                        <a
                                            href="delete_comment.php?id=<?php echo $comment['id']; ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus komentar ini?');">
                                            Hapus
                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

</body>

</html>