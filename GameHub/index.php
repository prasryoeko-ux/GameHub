<?php

session_start();
include "backend/config.php";

$search = isset($_GET['search'])
    ? $_GET['search']
    : "";

$game_type = isset($_GET['game_type'])
    ? $_GET['game_type']
    : "";

$filter = isset($_GET['filter'])
    ? $_GET['filter']
    : "";

$category = isset($_GET['category'])
    ? $_GET['category']
    : "";

$payment_type = isset($_GET['payment_type'])
    ? $_GET['payment_type']
    : "";


$sql = "
    SELECT games.*,
    COALESCE(AVG(ratings.rating),0) AS avg_rating
    FROM games
    LEFT JOIN ratings
    ON games.id = ratings.game_id
    WHERE 1=1
";

if ($filter == "gratis") {
    $sql .= " AND payment_type='Gratis'";
}

if ($filter == "rpg") {
    $sql .= " AND genre='RPG'";
}

if ($filter == "rpg") {
    $sql .= " AND genre='RPG'";
}

if ($filter == "battleroyale") {
    $sql .= " AND genre='Battle Royale'";
}

if ($search != "") {
    $sql .= " AND title
LIKE '%$search%'";
}


if ($game_type != "") {
    $sql .= " AND game_type=
'$game_type'";
}


if ($payment_type != "") {
    $sql .= " AND payment_type=
'$payment_type'";
}

if ($category != "") {
    $sql .= " AND genre='$category'";
}

$sql .= " GROUP BY games.id";

if ($filter == "top") {
    $sql .= " ORDER BY avg_rating DESC";
}

if ($filter == "trending") {
    $sql .= " ORDER BY avg_rating DESC, release_date DESC";
}


/* PAGINATION */

$limit = 12;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

/* TOTAL DATA FILTER */

$count_sql = $sql;

$total_result = mysqli_query(
    $conn,
    $count_sql
);

$total_rows = mysqli_num_rows(
    $total_result
);

$total_pages = ceil(
    $total_rows / $limit
);

/* BATASI DATA */
$sql .= " LIMIT $start,$limit";

/* QUERY GAME */
$query = mysqli_query(
    $conn,
    $sql
);

/* =========================
   TOTAL DATA
========================= */
$totalGames = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM games")
);

$totalUsers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$query_string = http_build_query([
    'search' => $search,
    'game_type' => $game_type,
    'payment_type' => $payment_type,
    'filter' => $filter,
    'category' => $category
]);

?>

<!DOCTYPE html>
<html>

<head>
    <title>GameHub</title>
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

                    <a href="#" class="dropdown-toggle">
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

            <?php
            if (isset($_SESSION['username'])) {
            ?>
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
                        <?php
                        echo $_SESSION['username'];
                        ?>
                    </span>

                </a>

                <a href="logout.php" class="logout-btn">
                    Logout
                </a>

            <?php
            } else {
            ?>

                <a href="login.php" class="login-btn">
                    Login
                </a>

            <?php
            }
            ?>

        </div>

    </header>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content fade-in">
            <span class="hero-tag">
                Gaming Platform
            </span>
            <h1>
                Discover Your
                <span>Favorite Games</span>
            </h1>
            <p>
                Explore reviews, ratings,
                trending games, and discover
                your next legendary adventure.
            </p>
            <div class="hero-stats">

                <div class="hero-stat">
                    <h3><?php echo $totalGames; ?>+</h3>
                    <span>Games</span>
                </div>

                <div class="hero-stat">
                    <h3><?php echo $totalUsers; ?>+</h3>
                    <span>Users</span>
                </div>

                <div class="hero-stat">
                    <h3>4.8★</h3>
                    <span>Average Rating</span>
                </div>

            </div>
        </div>
    </section>

    <div class="container">
        <hr>
        <form method="GET" class="search-box">
            <input
                type="text"
                name="search"
                placeholder="Cari game">
            <select name="game_type">
                <option value="">
                    Semua Tipe
                </option>
                <option value="Online">
                    Online
                </option>
                <option value="Offline">
                    Offline
                </option>
            </select>
            <select name="payment_type">
                <option value="">
                    Semua Status
                </option>
                <option value="Gratis">
                    Gratis
                </option>
                <option value="Berbayar">
                    Berbayar
                </option>
            </select>
            <button type="submit">
                Cari
            </button>
        </form>
        <hr>

        <div class="games-wrapper">

            <div class="games-sidebar">

                <a href="index.php?filter=trending" class="nav-filter">
                    Baru & Trending
                </a>

                <a href="index.php?filter=top" class="nav-filter">
                    Top Rating
                </a>

                <a href="index.php?filter=gratis" class="nav-filter">
                    Game Gratis
                </a>

                <a href="index.php?filter=battleroyale" class="nav-filter">
                    Battle Royale
                </a>

                <a href="index.php?filter=rpg" class="nav-filter">
                    RPG
                </a>

            </div>

            <div class="games-list">

                <?php while ($row = mysqli_fetch_assoc($query)) { ?>

                    <div class="steam-card fade-in">

                        <div class="steam-thumb">

                            <img src="images/<?php echo $row['image']; ?>">

                        </div>

                        <div class="steam-info">

                            <h2>
                                <?php echo $row['title']; ?>
                            </h2>

                            <div class="steam-tags">

                                <span>
                                    <?php echo $row['genre']; ?>
                                </span>

                                <span>
                                    <?php echo $row['game_type']; ?>
                                </span>

                            </div>

                            <p>
                                Discover exciting gameplay
                                and join millions of players.
                            </p>

                        </div>

                        <div class="steam-price">


                            <?php
                            if ($row['payment_type'] == "Gratis") {
                                echo "<span class='free'>FREE</span>";
                            } else {
                                echo "<span class='paid'>PAID</span>";
                            }
                            ?>
                            <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-detail">
                                View
                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

        <div class="pagination">

            <?php if ($page > 1) { ?>

                <a href="?<?php echo $query_string; ?>&page=<?php echo $page - 1; ?>">
                    ← Prev
                </a>

            <?php } ?>

            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
            ?>

                <a
                    href="?<?php echo $query_string; ?>&page=<?php echo $i; ?>"
                    class="<?php echo ($i == $page) ? 'active-page' : ''; ?>">
                    <?php echo $i; ?>
                </a>

            <?php } ?>

            <?php if ($page < $total_pages) { ?>

                <a href="?<?php echo $query_string; ?>&page=<?php echo $page + 1; ?>">
                    Next →
                </a>

            <?php } ?>

        </div>

        <section class="bottom-cta">

            <h2>
                Looking for personalized recommendations?
            </h2>

            <p>

                <?php if (isset($_SESSION['username'])) : ?>

                    Welcome back,
                    <?php echo $_SESSION['username']; ?>.
                    Continue exploring your favorite games.

                <?php else : ?>

                    Login now to discover games
                    tailored specifically for you.

                <?php endif; ?>

            </p>

            <div class="cta-stats">

                <div class="cta-box">
                    <h3> <?php echo $totalGames; ?>+</h3>
                    <span>Games</span>
                </div>

                <div class="cta-box">
                    <h3><?php echo $totalUsers; ?>+</h3>
                    <span>Users</span>
                </div>

                <div class="cta-box">
                    <h3>24/7</h3>
                    <span>Community</span>
                </div>

            </div>

            <?php if (!isset($_SESSION['username'])) : ?>

                <a href="login.php" class="btn btn-primary">
                    Login Now
                </a>

            <?php endif; ?>

        </section>

        <footer class="footer">

            <div>

                <h3>
                    GAMEHUB
                </h3>

                <p>
                    Discover, review, and explore
                    the best games from around
                    the world.
                </p>

                <p class="copyright">
                    © <?php echo date("Y"); ?> GameHub. All Rights Reserved.
                </p>

            </div>

            <div>

                <h3>
                    Explore
                </h3>

                <a href="#">
                    Trending Games
                </a><br>

                <a href="#">
                    Top Rated
                </a><br>

                <a href="#">
                    New Releases
                </a>

            </div>

            <div>

                <h3>
                    Community
                </h3>

                <a href="#">
                    Reviews
                </a><br>

                <a href="#">
                    Members
                </a>

                <a href="#">
                    Ratings
                </a>

            </div>

            <div>

                <h3>
                    Support
                </h3>

                <a href="#">
                    Help Center
                </a><br>

                <a href="#">
                    Contact
                </a><br>

                <a href="#">
                    Privacy Policy
                </a>

            </div>

        </footer>

        <script src="js/user/script.js"></script>
</body>

</html>