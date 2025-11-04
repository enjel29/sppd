<?php
include "../../config/koneksi.php";
date_default_timezone_set('Asia/Jakarta');

// Fetch instansi
$tampil = mysqli_query($koneksi, "SELECT * FROM instansi");
$rin    = mysqli_fetch_array($tampil);

// Fetch SPT + pegawai + golongan + nppt
$qry = mysqli_query($koneksi, "
    SELECT spt.*, pegawai.*, golongan.golongan, nppt.*
    FROM spt
    JOIN pegawai ON spt.id_pegawai = pegawai.id_pegawai
    JOIN golongan ON pegawai.id_golongan = golongan.id_golongan
    JOIN nppt ON spt.id_nppt = nppt.id_nppt
    WHERE spt.id_spt = '{$_GET['id']}'
");
$r = mysqli_fetch_array($qry);

// Explode pegawai IDs
$pegawai_ids = explode('-', $r['id_pegawai']);
?>

<style>
h1, h2, h3 { margin: 0; padding: 0; }
h1 { font-size: 22px; font-weight: bold; }
h2 { font-size: 22px; font-weight: normal; }
#wrapper { width: 780px; margin: 0 auto; }
#logo-kiri, #logo-kanan {
    position: absolute;
    top: 10px;
    height: auto;
}
#logo-kiri { left: 10px; width: 70px; }
#logo-kanan { right: 10px; width: 80px; }
hr { border-bottom: 5px double #000;}
#cop { text-align: center; position: relative; }
#header { text-align: center; margin-top: 20px; }
#isi { margin-top: 20px; }
table { width: 100%; }
td { vertical-align: top; padding: 4px; }
#footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    text-align: left;
    font-size: 12px;
}

@media print {
    #footer {
        position: fixed;
        bottom: 0;
    }
}
</style>

<body onload="javascript:print()">
<div id="wrapper">
    <div id="cop">
        <img id="logo-kiri" src="../../assets/img/logo_kota_manado.png" alt="Logo Kiri">
        <img id="logo-kanan" src="../../assets/img/logo_damkar.png" alt="Logo Kanan">
        <h2><span style="text-transform:uppercase"><?= $rin['namainstansi'] ?></span></h2>
        <h1><span style="text-transform:uppercase"><?= $rin['keteranganinstansi'] ?></span></h1>
        <?= $rin['alamatlengkapinstansi'] ?> <?= $rin['kodepos'] ?><br>
        Telp. <?= $rin['telp'] ?> / Call Center: 112<br>
        Email. <?= $rin['faks'] ?>
    </div>

    <hr>

    <div id="header">
        <h2><u>SURAT PERINTAH TUGAS</u></h2>
        NOMOR: <?= $r['no_spt'] ?>
    </div>

    <div id="isi">
        <table>
            <tr>
                <td width="100">Dasar</td>
                <td width="10">:</td>
                <td>
                    <ol style="margin:0; padding-left:20px;">
                        <?= $r['dasar_hukum'] ?>
                    </ol>
                </td>
            </tr>
        </table>

        <h1 style="margin-top:20px; text-align:center;">MEMERINTAHKAN</h1>

            <table border="0" cellpadding="4" cellspacing="0" style="margin-top:10px; width:100%;">
                <tr>
                    <td width="100" valign="top">Kepada</td>
                    <td width="10">:</td>
                    <td>
                    <table border="0" cellpadding="4" cellspacing="0" style="width:100%; margin-bottom:10px;">
                        <?php
                        $nomer = 1;
                        foreach ($pegawai_ids as $id) {
                            $sql = mysqli_query($koneksi, "
                                SELECT pegawai.*, golongan.golongan
                                FROM pegawai
                                JOIN golongan ON pegawai.id_golongan = golongan.id_golongan
                                WHERE pegawai.id_pegawai = '$id'
                            ");
                            $p = mysqli_fetch_array($sql);
                            echo "
                            <tr>
                                <td width='30'>{$nomer}.</td>
                                <td width='150'>Nama</td>
                                <td width='10'>:</td>
                                <td>{$p['nama']}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Pangkat/Golongan</td>
                                <td>:</td>
                                <td>{$p['pangkat']} / {$p['golongan']}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>NIP</td>
                                <td>:</td>
                                <td>{$p['nip']}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Jabatan</td>
                                <td>:</td>
                                <td>{$p['jabatan']}</td>
                            </tr>
                            <tr><td colspan='4'>&nbsp;</td></tr>
                            ";
                            $nomer++;
                        }
                        ?>
                    </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">Untuk</td>
                    <td>:</td>
                    <td><?= $r['tugas'] ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>
                                    <table border="0" cellpadding="4" cellspacing="0" style="width:100%; margin-bottom:10px;">
                            <tr>
                                <td width="50">Hari</td>
                                <td width="10">:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>:</td>
                                <td><?= date("d-m-Y", strtotime($r['tgl_pergi'])) ?> s.d <?= date("d-m-Y", strtotime($r['tgl_kembali'])) ?></td>
                            </tr>
                            <tr>
                                <td>Pukul</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>Tempat</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        <table style="margin-top:40px;">
            <tr>
                <td width="50%"></td>
                <td align="center">
                    Manado, <?= date("d F Y") ?><br>
                    <?= $rin['pimpinaninstansi'] ?><br>
                    SEKRETARIS DINAS,<br><br><br><br>
                    <u><?= $rin['namapimpinaninstansi'] ?></u><br>
                    NIP. <?= $rin['nippimpinaninstansi'] ?>
                </td>
            </tr>
        </table>
    </div>
    <div id="footer">
        <p>Tembusan : </p>
        <p font-style="italic">Arsip</p>
    </div>
</div>
</body>