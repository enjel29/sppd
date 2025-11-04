<?php
session_start();
include "../../config/koneksi.php";

$module = $_GET['module'];
$act    = $_GET['act'];

if ($module == 'tujuan' && $act == 'update') {
    mysqli_query(
        $koneksi,
        "UPDATE tujuan 
            SET tujuan = '{$_POST['tujuan']}' 
          WHERE id_tujuan = '{$_POST['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'tujuan' && $act == 'hapus') {
    mysqli_query(
        $koneksi,
        "DELETE FROM tujuan 
          WHERE id_tujuan = '{$_GET['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'tujuan' && $act == 'input') {
    mysqli_query(
        $koneksi,
        "INSERT INTO tujuan (tujuan) 
         VALUES ('{$_POST['tujuan']}')"
    );
    header('Location: ../../media.php?module=' . $module);
}
?>