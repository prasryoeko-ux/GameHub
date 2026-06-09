<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../backend/config.php';

$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;

mysqli_query(
    $conn,
    "DELETE FROM comments
    WHERE id='$id'"
);

header("Location: comments.php?hapus=1");
exit;
