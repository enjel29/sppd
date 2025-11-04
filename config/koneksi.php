<?php
// config/koneksi.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$server   = "sql210.infinityfree.com";
$username = "if0_40019437";
$password = "lUZ7gaRkk5F";
$database = "if0_40019437_p_sppd";

// open connection and select database in one call
$koneksi = mysqli_connect($server, $username, $password, $database)
    or die("Koneksi gagal: " . mysqli_connect_error());

// (optional) set charset
mysqli_set_charset($koneksi, "utf8");
?>