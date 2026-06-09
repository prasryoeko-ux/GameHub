<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

if (!isset($_GET['id'])) {
    die("ID game tidak ditemukan");
}

$id = (int) $_GET['id'];

$query = mysqli_query(
    $conn,
    "DELETE FROM games
    WHERE id='$id'"
);

if ($query) {

    header("Location: index.php?hapus=1");
    exit;
} else {

    echo "Gagal menghapus game";
}
