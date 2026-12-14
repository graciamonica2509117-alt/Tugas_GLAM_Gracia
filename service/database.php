<?php
$hostname = "localhost:3404";
$username = "root";
$password = "root";
$database_name = "db_tugas6_glam_gracia";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if (!$db) {
    die("Koneksi basis data gagal: " . mysqli_connect_error());
}