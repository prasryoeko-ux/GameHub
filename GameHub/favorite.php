<?php

session_start();
require_once __DIR__ . '/backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query(
        $conn,
        "DELETE FROM favorites
        WHERE user_id='$user_id'
        AND game_id='$id'"
    );
    header("Location:favorite.php");
    exit();
}

$query = mysqli_query(
    $conn,
    "SELECT games.*
    FROM favorites
    JOIN games
    ON favorites.game_id=games.id
    WHERE favorites.user_id='$user_id'"
);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Game Favorit</title>
    <link rel="stylesheet" href="css/user/style.css">
</head>

<body>
    <h1>Favorite</h1>
    <br><br>
    <div class="game-container">
        <a href="index.php">
            Kembali ke Home
        </a>

        <?php
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <div class="game-card">
                <img src="images/<?php echo $row['image']; ?>">
                <div class="game-info">
                    <h2>
                        <?php echo $row['title']; ?>
                    </h2>
                    <p>
                        genre: <?php echo $row['game_type']; ?>
                    </p>
                    <p>
                        <?php echo $row['payment_type']; ?>
                    </p>
                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn">
                        Lihat Detail
                    </a>
                    <br>
                </div>
                <a href="favorite.php?hapus=<?php echo $row['id']; ?>" class="btn" style="background-color:#e74c3c;">
                    Hapus dari Favorit
                </a>
            </div>
    </div>
<?php
        }
?>
</div>
</body>
<script src="js/user/script.js"></script>

</html>