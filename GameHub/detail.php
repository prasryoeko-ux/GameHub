<?php

session_start();
require_once __DIR__ . '/backend/config.php';

$id = $_GET['id'];
if (isset($_POST['send'])) {
    if (isset($_SESSION['user_id'])) {
        $comment = $_POST['comment'];
        $user_id = $_SESSION['user_id'];
        mysqli_query(
            $conn,
            "INSERT INTO comments
            (user_id,game_id,comment)
            VALUES
            ('$user_id','$id','$comment')"
        );
    } else {
        echo "Silakan login terlebih dahulu";
    }
}

// FAVORIT
if (isset($_POST['favorite'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $cek = mysqli_query(
            $conn,
            "SELECT * FROM favorites
            WHERE user_id='$user_id'
            AND game_id='$id'"
        );
        if (mysqli_num_rows($cek) == 0) {
            mysqli_query(
                $conn,
                "INSERT INTO favorites
                (user_id,game_id)
                VALUES
                ('$user_id','$id')"
            );
        }
    }
}


// RATING
if (isset($_POST['rate'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $check = mysqli_query(
            $conn,
            "SELECT * FROM ratings
            WHERE user_id='$user_id'
            AND game_id='$id'"
        );
        if (mysqli_num_rows($check) > 0) {
            mysqli_query(
                $conn,
                "UPDATE ratings
                SET rating='$rating'
                WHERE user_id='$user_id'
                AND game_id='$id'"
            );
        } else {
            mysqli_query(
                $conn,
                "INSERT INTO ratings
                (user_id,game_id,rating)
                VALUES
                ('$user_id','$id','$rating')"
            );
        }
    }
}

?><?php
    $query = mysqli_query(
        $conn,
        "SELECT * FROM games WHERE id='$id'"
    );
    $game = mysqli_fetch_assoc($query);

    $related_games = mysqli_query(
        $conn,
        "SELECT * FROM games
        WHERE genre='{$game['genre']}'
        AND id != '$id'
        LIMIT 4"
    );
    ?>



<!DOCTYPE html>
<html>

<head>
    <title><?php echo $game['title']; ?></title>
    <link rel="stylesheet" href="css/user/style.css">
</head>

<body>
    <header class="navbar">
        <div class="nav-left">
            <a href="index.php" class="logo">
                GAME<span>HUB</span>
            </a>
            <nav class="nav-links">

                <a href="index.php">
                    Home
                </a>

                <div class="dropdown">

                    <a href="#">
                        Categories ▼
                    </a>

                    <div class="dropdown-menu">

                        <a href="index.php?category=MOBA">
                            MOBA
                        </a>

                        <a href="index.php?category=Battle Royale">
                            Battle Royale
                        </a>

                        <a href="index.php?category=RPG">
                            RPG
                        </a>

                        <a href="index.php?category=Strategy">
                            Strategy
                        </a>

                        <a href="index.php?category=Simulation">
                            Simulation
                        </a>

                        <a href="index.php?category=Sandbox">
                            Sandbox
                        </a>

                        <a href="index.php?category=Racing">
                            Racing
                        </a>

                    </div>

                </div>

            </nav>
        </div>
        <div class="nav-right">

            </a>
            <?php if (isset($_SESSION['user_id'])) { ?>

                <a href="profile.php" class="profile-btn">

                    <div class="profile-avatar">

                        <?php
                        echo strtoupper(
                            substr(
                                $_SESSION['username'],
                                0,
                                1
                            )
                        );
                        ?>
                    </div>
                    <span>
                        <?php echo $_SESSION['username']; ?>
                    </span>
                </a>
                <a href="logout.php" class="logout-btn">
                    Logout
                </a>
            <?php } else { ?>
                <a href="login.php" class="login-btn">
                    Login
                </a>
            <?php } ?>
        </div>
    </header>
    <div class="detail-page">
        <!-- HERO SECTION -->
        <div class="detail-hero">
            <!-- GAMBAR BANNER -->
            <img
                src="images/<?php echo $game['image']; ?>"
                class="detail-banner">
            <!-- OVERLAY GELAP -->
            <div class="detail-overlay"></div>
            <!-- ISI HERO -->
            <div class="detail-hero-content">
                <!-- GENRE -->
                <span class="detail-tag">
                    <?php echo $game['genre']; ?>
                </span>
                <!-- JUDUL GAME -->
                <h1>
                    <?php echo $game['title']; ?>
                </h1>
                <!-- INFO META -->
                <div class="detail-meta">
                    <span>
                        <?php echo $game['game_type']; ?>
                    </span>
                    <span>
                        <?php echo $game['payment_type']; ?>
                    </span>
                    <span>
                        <?php echo $game['developer']; ?>
                    </span>
                </div>
            </div>
        </div>
        <!-- CONTENT -->
        <div class="container">
            <div class="detail-layout">
                <div class="game-overview">
                    <div class="overview-image">
                        <img
                            src="images/<?php echo $game['image']; ?>"
                            alt="<?php echo $game['title']; ?>">
                    </div>
                    <div class="overview-info">
                        <h2>
                            Informasi Game
                        </h2>
                        <div class="info-row">
                            <span>Genre</span>
                            <strong>
                                <?php echo $game['genre']; ?>
                            </strong>
                        </div>
                        <div class="info-row">
                            <span>Tipe</span>
                            <strong>
                                <?php echo $game['game_type']; ?>
                            </strong>
                        </div>
                        <div class="info-row">
                            <span>Status</span>
                            <strong>
                                <?php echo $game['payment_type']; ?>
                            </strong>
                        </div>
                        <div class="info-row">
                            <span>Developer</span>
                            <strong>
                                <?php echo $game['developer']; ?>
                            </strong>
                        </div>
                        <div class="info-row">
                            <span>Rilis</span>
                            <strong>
                                <?php echo $game['release_date']; ?>
                            </strong>
                        </div>
                    </div>
                </div>
                <div class="description-card">
                    <h2>
                        Tentang Game
                    </h2>
                    <p>
                        <?php echo $game['description']; ?>
                    </p>
                </div>
                <!-- GAME SERUPA -->
                <section class="similar-games">
                    <h2>
                        Game Serupa
                    </h2>

                    <div class="similar-slider">

                        <?php
                        while ($related = mysqli_fetch_assoc($related_games)) {
                        ?>

                            <a
                                href="detail.php?id=<?php echo $related['id']; ?>"
                                class="similar-card">

                                <div class="similar-thumb">

                                    <img
                                        src="images/<?php echo $related['image']; ?>"
                                        alt="<?php echo $related['title']; ?>">

                                </div>

                                <div class="similar-info">

                                    <h3>
                                        <?php echo $related['title']; ?>
                                    </h3>

                                    <span>
                                        <?php echo $related['genre']; ?>
                                    </span>

                                </div>

                            </a>

                        <?php } ?>

                    </div>

                </section>
                <div class="detail-section">
                    <div class="detail-actions-grid">
                        <!-- RATING -->
                        <div class="modern-card">
                            <h2>
                                Rating Game
                            </h2>
                            <?php
                            if (isset($_SESSION['user_id'])) {
                            ?>
                                <div class="rating-box">
                                    <form method="POST">
                                        <select name="rating" required>
                                            <option value="">
                                                Pilih Rating
                                            </option>
                                            <option value="1">
                                                ⭐ 1
                                            </option>
                                            <option value="2">
                                                ⭐⭐ 2
                                            </option>
                                            <option value="3">
                                                ⭐⭐⭐ 3
                                            </option>
                                            <option value="4">
                                                ⭐⭐⭐⭐ 4
                                            </option>
                                            <option value="5">
                                                ⭐⭐⭐⭐⭐ 5
                                            </option>
                                        </select>
                                        <button
                                            type="submit"
                                            name="rate"
                                            class="favorite-btn">
                                            Kirim Rating
                                        </button>
                                    </form>
                                    <?php
                                    $avg = mysqli_query(
                                        $conn,
                                        "SELECT AVG(rating)
                                            AS total_rating
                                            FROM ratings
                                            WHERE game_id='$id'"
                                    );
                                    $data = mysqli_fetch_assoc($avg);
                                    ?>
                                    <div class="avg-rating">
                                        ⭐
                                        <?php
                                        if ($data['total_rating']) {
                                            echo round(
                                                $data['total_rating'],
                                                1
                                            );
                                        } else {
                                            echo "Belum ada rating";
                                        }
                                        ?>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <p>
                                    Login untuk memberi rating.
                                </p>
                            <?php
                            }
                            ?>
                        </div>
                        <!-- FAVORIT -->
                        <div class="modern-card">
                            <h2>
                                Favorit
                            </h2>
                            <?php
                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $cek = mysqli_query(
                                    $conn,
                                    "SELECT * FROM favorites
                                        WHERE user_id='$user_id'
                                        AND game_id='$id'"
                                );
                                if (mysqli_num_rows($cek) > 0) {
                            ?>
                                    <div class="favorite-added">
                                        Sudah ada di favorit
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <form method="POST">
                                        <button
                                            type="submit"
                                            name="favorite"
                                            class="favorite-btn">
                                            Tambahkan ke Favorit
                                        </button>
                                    </form>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <!-- KOMENTAR -->
                        <div class="comment-section">
                            <h2>
                                Komentar
                            </h2>
                            <?php
                            if (isset($_SESSION['user_id'])) {
                            ?>
                                <form method="POST" class="comment-form">
                                    <textarea
                                        name="comment"
                                        placeholder="Tulis komentar tentang game ini..."
                                        required>
                                        </textarea>
                                    <button
                                        type="submit"
                                        name="send"
                                        class="favorite-btn">
                                        Kirim Komentar
                                    </button>
                                </form>
                            <?php
                            } else {
                            ?>
                                <p>
                                    Silakan login untuk memberi komentar.
                                </p>
                                <br>
                                <a href="login.php" class="favorite-btn">
                                    Login
                                </a>
                            <?php
                            }
                            ?>
                            <!-- LIST KOMENTAR -->
                            <div class="comments-list">
                                <?php
                                $comments = mysqli_query(
                                    $conn,
                                    "SELECT comments.*,users.username
                                        FROM comments
                                        JOIN users
                                        ON comments.user_id=users.id
                                        WHERE game_id='$id'
                                        ORDER BY comments.id DESC"
                                );
                                while ($row = mysqli_fetch_assoc($comments)) {
                                ?>
                                    <div class="comment-card">
                                        <div class="comment-user">
                                            <div class="comment-avatar">
                                                <?php
                                                echo strtoupper(
                                                    substr(
                                                        $row['username'],
                                                        0,
                                                        1
                                                    )
                                                );
                                                ?>
                                            </div>
                                            <h4>
                                                <?php echo $row['username']; ?>
                                            </h4>
                                        </div>
                                        <p>
                                            <?php echo $row['comment']; ?>
                                        </p>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="related-section">

        <div class="related-grid">

            <?php
            while ($related = mysqli_fetch_assoc($related_games)) {
            ?>

                <a
                    href="detail.php?id=<?php echo $related['id']; ?>"
                    class="related-card">

                    <img
                        src="images/<?php echo $related['image']; ?>"
                        alt="<?php echo $related['title']; ?>">

                    <div class="related-info">

                        <h3>
                            <?php echo $related['title']; ?>
                        </h3>

                        <span>
                            <?php echo $related['genre']; ?>
                        </span>

                    </div>

                </a>

            <?php } ?>

        </div>

    </div>
    <script src="js/user/script.js"></script>
</body>

</html>