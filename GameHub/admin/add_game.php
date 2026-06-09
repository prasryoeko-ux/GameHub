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

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $game_type = $_POST['game_type'];
    $payment_type = $_POST['payment_type'];
    $description = $_POST['description'];
    $developer = $_POST['developer'];
    $release_date = $_POST['release_date'];

    /* upload gambar */
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file(
        $tmp,
        "../images/" . $image
    );

    /* simpan database */
    mysqli_query(
        $conn,
        "INSERT INTO games
        (title,image,genre,game_type,
        payment_type,description,
        developer,release_date)
        VALUES
        ('$title','$image','$genre',
        '$game_type','$payment_type',
        '$description','$developer',
        '$release_date')"
    );

    echo "Game berhasil ditambahkan";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Game</title>
    <link rel="stylesheet"
        href="../css/style.css">
</head>

<body>
    <div class="navbar">
        <div class="logo">
            Admin GameHub
        </div>
        <div class="menu">
            <a href="index.php">
                Dashboard
            </a>
            <a href="../index.php">
                Home
            </a>
        </div>
    </div>
    <div class="container">
        <div class="detail-box">
            <h1>Tambah Game</h1>
            <br>
            <form
                method="POST"
                enctype="multipart/form-data">
                <input
                    type="text"
                    name="title"
                    placeholder="Nama Game"
                    required
                    style="width:100%;margin-bottom:15px;">
                <input
                    type="text"
                    name="genre"
                    placeholder="Genre"
                    required
                    style="width:100%;margin-bottom:15px;">
                <select
                    name="game_type"
                    style="width:100%;margin-bottom:15px;">
                    <option value="Online">
                        Online
                    </option>
                    <option value="Offline">
                        Offline
                    </option>
                </select>
                <select
                    name="payment_type"
                    style="width:100%;margin-bottom:15px;">
                    <option value="Gratis">
                        Gratis
                    </option>
                    <option value="Berbayar">
                        Berbayar
                    </option>
                </select>
                <textarea
                    name="description"
                    placeholder="Deskripsi"
                    style="
                    width:100%;
                    height:120px;
                    margin-bottom:15px;
                    "></textarea>
                <input
                    type="text"
                    name="developer"
                    placeholder="Developer"
                    required
                    style="width:100%;margin-bottom:15px;">
                <input
                    type="date"
                    name="release_date"
                    required
                    style="width:100%;margin-bottom:15px;">
                <input
                    type="file"
                    name="image"
                    required
                    style="margin-bottom:15px;">
                <button
                    type="submit"
                    name="add">
                    Tambah Game
                </button>
            </form>
        </div>
    </div>
</body>

</html>