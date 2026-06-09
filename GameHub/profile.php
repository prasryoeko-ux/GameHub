<?php

session_start();
require_once __DIR__ . '/backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location:login.php");
    exit();
}

if (isset($_GET['remove'])) {

    $game_id = $_GET['remove'];

    mysqli_query(
        $conn,
        "DELETE FROM favorites
        WHERE user_id='" . $_SESSION['user_id'] . "'
        AND game_id='$game_id'"
    );

    header("Location:profile.php");

    exit();
}

if (isset($_GET['remove'])) {

    $game_id = $_GET['remove'];

    mysqli_query(
        $conn,
        "DELETE FROM favorites
        WHERE user_id='" . $_SESSION['user_id'] . "'
        AND game_id='$game_id'"
    );

    header("Location:profile.php");

    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);


/* Hitung komentar */
$comment = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
    FROM comments
    WHERE user_id='$user_id'"
);

$totalComment = mysqli_fetch_assoc($comment);


/* Hitung favorit */
$favorite = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
FROM favorites
WHERE user_id='$user_id'"
);

/* Hitung rating */
$rating = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
    FROM ratings
    WHERE user_id='$user_id'"
);

$totalRating = mysqli_fetch_assoc($rating);


$favorites = mysqli_query(
    $conn,
    "SELECT
    games.*,
    AVG(ratings.rating) AS avg_rating

    FROM favorites

    JOIN games
    ON favorites.game_id = games.id

    LEFT JOIN ratings
    ON ratings.game_id = games.id

    WHERE favorites.user_id='$user_id'

    GROUP BY games.id

    ORDER BY favorites.id DESC"
);

$totalFavorite = mysqli_fetch_assoc($favorite);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="css/user/style.css">
</head>

<body>
    <div class="navbar">
        <div class="menu">

            <a href="index.php" class="nav-btn">
                Home
            </a>

            <a href="logout.php" class="nav-btn logout-btn">
                Logout
            </a>

        </div>
    </div>
    <div class="profile-page">

        <div class="profile-layout">

            <!-- SIDEBAR -->
            <div class="profile-sidebar">

                <div class="profile-avatar-big">
                    <?php
                    echo strtoupper(
                        substr(
                            $user['username'],
                            0,
                            1
                        )
                    );
                    ?>
                </div>

                <h2>
                    <?php echo $user['username']; ?>
                </h2>

                <div class="profile-stats">

                    <div class="profile-stat">
                        <span>Favorite</span>
                        <strong>
                            <?php
                            echo $totalFavorite['total'];
                            ?>
                        </strong>
                    </div>

                    <div class="profile-stat">
                        <span>Rating</span>
                        <strong>
                            <?php
                            echo $totalRating['total'];
                            ?>
                        </strong>
                    </div>

                    <div class="profile-stat">
                        <span>Komentar</span>
                        <strong>
                            <?php
                            echo $totalComment['total'];
                            ?>
                        </strong>
                    </div>

                </div>

                <div class="profile-info">

                    <p>
                        <?php echo $user['email']; ?>
                    </p>

                    <p>
                        User ID:
                        <?php echo $user['id']; ?>
                    </p>

                </div>

            </div>

            <!-- FAVORITE GAMES -->
            <div class="profile-content">
                <div class="profile-header">

                    <div>

                        <span class="profile-subtitle">
                            GameHub Profile
                        </span>

                    </div>

                </div>

                <h2>
                    My Favorite Games
                    (<?php echo $totalFavorite['total']; ?>)
                </h2>

                <div class="favorite-grid">

                    <?php
                    while (
                        $game =
                        mysqli_fetch_assoc($favorites)
                    ) {
                    ?>

                        <a
                            href="detail.php?id=<?php echo $game['id']; ?>"
                            class="favorite-card">

                            <img
                                src="images/<?php echo $game['image']; ?>"
                                alt="">

                            <div class="favorite-card-info">

                                <div class="favorite-badge">
                                    <?php echo $game['genre']; ?>
                                </div>

                                <h3>
                                    <?php echo $game['title']; ?>
                                </h3>
                                <a
                                    href="profile.php?remove=<?php echo $game['id']; ?>"
                                    class="remove-favorite">
                                    Hapus Favorit

                                </a>

                                <div class="favorite-rating">

                                    ⭐

                                    <?php

                                    if ($game['avg_rating']) {

                                        echo round(
                                            $game['avg_rating'],
                                            1
                                        );
                                    } else {

                                        echo "0";
                                    }

                                    ?>

                                </div>

                            </div>

                        </a>

                    <?php
                    }
                    ?>

                </div>

            </div>

        </div>

    </div>
    <script src="js/user/script.js"></script>
</body>

</html>