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

/*
    Jangan biarkan admin menghapus dirinya sendiri
*/

if ($id == $_SESSION['user_id']) {

    header("Location: users.php?error=selfdelete");
    exit;
}

mysqli_query(
    $conn,
    "DELETE FROM users
    WHERE id='$id'"
);

header("Location: users.php?hapus=1");
exit;
