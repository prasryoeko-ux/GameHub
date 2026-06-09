<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

if (!$conn) {
    die('Koneksi database gagal.');
}

if (!isset($_GET['id'])) {
    die('ID game tidak ditemukan.');
}

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM games WHERE id = $id");
$game = mysqli_fetch_assoc($result);

if (!$game) {
    die('Game tidak ditemukan.');
}

$successMessage = '';
$errorMessage = '';

if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $game_type = mysqli_real_escape_string($conn, $_POST['game_type']);
    $payment_type = mysqli_real_escape_string($conn, $_POST['payment_type']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $developer = mysqli_real_escape_string($conn, $_POST['developer']);
    $release_date = mysqli_real_escape_string($conn, $_POST['release_date']);

    $image = $game['image'];
    if (isset($_FILES['image']) && $_FILES['image']['name'] !== '') {
        $newImage = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        if (move_uploaded_file($tmp, __DIR__ . '/../images/' . $newImage)) {
            $image = mysqli_real_escape_string($conn, $newImage);
        } else {
            $errorMessage = 'Gagal mengunggah gambar baru.';
        }
    }

    if ($errorMessage === '') {
        $updateQuery = "UPDATE games SET
            title = '$title',
            genre = '$genre',
            game_type = '$game_type',
            payment_type = '$payment_type',
            description = '$description',
            developer = '$developer',
            release_date = '$release_date',
            image = '$image'
            WHERE id = $id";

        if (mysqli_query($conn, $updateQuery)) {
            $successMessage = 'Game berhasil diperbarui.';
            $result = mysqli_query($conn, "SELECT * FROM games WHERE id = $id");
            $game = mysqli_fetch_assoc($result);
        } else {
            $errorMessage = 'Gagal memperbarui game: ' . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Game</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="navbar">
        <div class="logo">
            Admin GameHub
        </div>
        <div class="menu">
            <a href="index.php">Dashboard</a>
            <a href="add_game.php">Tambah Game</a>
            <a href="../index.php">Home</a>
        </div>
    </div>
    <div class="container">
        <div class="detail-box">
            <h1>Edit Game</h1>

            <?php if ($successMessage) : ?>
                <div class="success-message"><?php echo $successMessage; ?></div>
            <?php endif; ?>

            <?php if ($errorMessage) : ?>
                <div class="error-message"><?php echo $errorMessage; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" value="<?php echo htmlspecialchars($game['title']); ?>" placeholder="Nama Game" required style="width:100%;margin-bottom:15px;">
                <input type="text" name="genre" value="<?php echo htmlspecialchars($game['genre']); ?>" placeholder="Genre" required style="width:100%;margin-bottom:15px;">
                <select name="game_type" style="width:100%;margin-bottom:15px;">
                    <option value="Online" <?php echo $game['game_type'] === 'Online' ? 'selected' : ''; ?>>Online</option>
                    <option value="Offline" <?php echo $game['game_type'] === 'Offline' ? 'selected' : ''; ?>>Offline</option>
                </select>
                <select name="payment_type" style="width:100%;margin-bottom:15px;">
                    <option value="Gratis" <?php echo $game['payment_type'] === 'Gratis' ? 'selected' : ''; ?>>Gratis</option>
                    <option value="Berbayar" <?php echo $game['payment_type'] === 'Berbayar' ? 'selected' : ''; ?>>Berbayar</option>
                </select>
                <textarea name="description" placeholder="Deskripsi" style="width:100%;height:120px;margin-bottom:15px;"><?php echo htmlspecialchars($game['description']); ?></textarea>
                <input type="text" name="developer" value="<?php echo htmlspecialchars($game['developer']); ?>" placeholder="Developer" required style="width:100%;margin-bottom:15px;">
                <input type="date" name="release_date" value="<?php echo htmlspecialchars($game['release_date']); ?>" required style="width:100%;margin-bottom:15px;">
                <div style="margin-bottom:15px;">
                    <label>Gambar saat ini:</label><br>
                    <img src="../images/<?php echo htmlspecialchars($game['image']); ?>" alt="Cover Game" style="max-width:200px;display:block;margin-top:10px;">
                </div>
                <input type="file" name="image" style="margin-bottom:15px;">
                <button type="submit" name="update">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>

</html>