<?php
session_start();
include "../../config/koneksi.php";

$module = $_GET['module'];
$act    = $_GET['act'];

if ($module == 'kwitansi' && $act == 'hapus') {
    mysqli_query(
        $koneksi,
        "DELETE FROM kwitansi WHERE id_kwitansi = '{$_GET['id']}'"
    );
    header('Location: ../../media.php?module=' . $module);
}
elseif ($module == 'kwitansi' && $act == 'input') {
    mysqli_query(
        $koneksi,
        "INSERT INTO kwitansi
            (id_sppd,id_pegawai,dari,untuk,lama,lumpsum,penginapan,transportasi,tujuan)
         VALUES
            (
              '{$_POST['id_sppd']}',
              '{$_POST['id_pegawai']}',
              '{$_POST['dari']}',
              '{$_POST['untuk']}',
              '{$_POST['lama']}',
              '{$_POST['lumpsum']}',
              '{$_POST['penginapan']}',
              '{$_POST['transportasi']}',
              '{$_POST['tujuan']}'
            )"
    );
    header('Location: ../../media.php?module=' . $module);
}
?>