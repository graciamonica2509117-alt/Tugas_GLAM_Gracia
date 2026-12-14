<?php
session_start();

if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

require_once "service/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql_delete = "DELETE FROM koleksi_museum WHERE id_koleksi = $id";
    if (mysqli_query($db, $sql_delete)) {
        header("Location: katalog.php?status=deleted");
        exit();
    } else {
        die("Gagal menghapus data artefak: " . mysqli_error($db));
    }
}

header("Location: katalog.php");
exit();