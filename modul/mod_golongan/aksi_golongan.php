<?php
session_start();
include "../../config/koneksi.php";

$module = $_GET['module'];
$act    = $_GET['act'];

if ($module == 'golongan' && $act == 'update') {
    mysqli_query(
        $koneksi,
        "UPDATE golongan 
           SET golongan = '{$_POST['golongan']}' 
         WHERE id_golongan = '{$_POST['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'golongan' && $act == 'hapus') {
    mysqli_query(
        $koneksi,
        "DELETE FROM golongan 
          WHERE id_golongan = '{$_GET['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'golongan' && $act == 'input') {
    mysqli_query(
        $koneksi,
        "INSERT INTO golongan (golongan) 
         VALUES ('{$_POST['golongan']}')"
    );
    header('Location: ../../media.php?module=' . $module);
}
?>