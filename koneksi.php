<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "nwind2211";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
