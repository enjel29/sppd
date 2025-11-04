<?php
session_start();
error_reporting(0);
include "config/koneksi.php";

if ($_POST['tipe'] == "operator" || $_POST['tipe'] == "kabag") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $login    = mysqli_query(
        $koneksi,
        "SELECT * FROM admins 
         WHERE username='{$username}' 
           AND password='{$password}'"
    );
    $ketemu = mysqli_num_rows($login);
    $r      = mysqli_fetch_array($login);

    // Apabila username dan password ditemukan
    if ($ketemu > 0) {
        $_SESSION['namauser'] = $r['username'];
        $_SESSION['passuser'] = $r['password'];
        $_SESSION['level']    = $r['level'];
        header('Location: media.php?module=home');
    } else {
        header('Location: index.php?log=2');
    }
} else {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $login    = mysqli_query(
        $koneksi,
        "SELECT * FROM pegawai 
         WHERE username='{$username}' 
           AND password='{$password}'"
    );
    $ketemu = mysqli_num_rows($login);
    $r      = mysqli_fetch_array($login);

    // Apabila username dan password ditemukan
    if ($ketemu > 0) {
        $_SESSION['id_pegawai'] = $r['id_pegawai'];
        $_SESSION['namauser']   = $r['username'];
        $_SESSION['passuser']   = $r['password'];
        $_SESSION['level']      = $r['level'];
        header('Location: media.php?module=home');
    } else {
        header('Location: index.php?log=2');
    }
}
?>