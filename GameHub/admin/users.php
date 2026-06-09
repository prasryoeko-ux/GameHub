<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Kelola User</title>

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

                <a href="users.php" class="active">
                    Kelola User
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
                        Daftar User
                    </h2>

                </div>

                <?php if (isset($_GET['hapus'])) : ?>

                    <div class="success-message">
                        User berhasil dihapus.
                    </div>

                <?php endif; ?>

                <div class="table-wrapper">

                    <table class="admin-table">

                        <thead>

                            <tr>

                                <th>Foto</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Bergabung</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($user = mysqli_fetch_assoc($query)) : ?>

                                <tr>

                                    <td>

                                        <img
                                            src="../images/profile/<?php echo $user['profile_image']; ?>"
                                            class="user-avatar">

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </td>

                                    <td>

                                        <span class="
                                        <?php echo $user['role'] == 'admin'
                                            ? 'role-admin'
                                            : 'role-user'; ?>">
                                            <?php echo ucfirst($user['role']); ?>

                                        </span>

                                    </td>

                                    <td>
                                        <?php echo $user['created_at']; ?>
                                    </td>

                                    <td>

                                        <a
                                            href="delete_user.php?id=<?php echo $user['id']; ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus user ini?');">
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