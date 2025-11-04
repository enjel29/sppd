<?php
session_start();
include "../../config/koneksi.php";

$module = $_GET['module'];
$act    = $_GET['act'];

if ($module == 'transportasi' && $act == 'update') {
    mysqli_query(
        $koneksi,
        "UPDATE transportasi
            SET transportasi = '{$_POST['transportasi']}'
          WHERE id_transportasi = '{$_POST['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'transportasi' && $act == 'hapus') {
    mysqli_query(
        $koneksi,
        "DELETE FROM transportasi
          WHERE id_transportasi = '{$_GET['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'transportasi' && $act == 'input') {
    mysqli_query(
        $koneksi,
        "INSERT INTO transportasi (transportasi)
         VALUES ('{$_POST['transportasi']}')"
    );
    header('Location: ../../media.php?module=' . $module);
}
?>