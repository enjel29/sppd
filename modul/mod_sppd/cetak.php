<?php
include "../../config/koneksi.php";
include "../../config/fungsi_indotgl.php";

$tampil = mysqli_query($koneksi, "SELECT * FROM instansi");
$rin    = mysqli_fetch_array($tampil);
?>
<style>
h2,h1,h3{  
    padding:0;
    margin:0;
}
h1 {
    font-size:22px;
    font-weight:bold
}
h2 {
    font-size:22px;
    font-weight:normal
}
#wrapper {
    width:780px;
    margin:0 auto;
    font-size:15px;
}
#ol {margin:0}
/* #logo {
    width:95px;
    float:left;    
    margin-bottom:8px;
} */
#logo-kiri {
    left: 10px;
    width: 70px;
    height: auto;
    position: absolute;
    top: 10px;
}
#logo-kanan {
    right: 10px;
    width: 80px;
    height: auto;
    position: absolute;
    top: 10px;
}
hr{
    border-bottom: 5px double #000;
    clear:both
}
#cop {
    text-align:center;
    position: relative;
}
#kanan{
    clear:both;
    width:auto;
    float:right;
    margin-bottom:10px;
}
#header {
    clear:both;text-align:center;
}

#garis1{border-top:double 5px #000000;border-bottom:1px solid #000}
#garis2 {border-bottom:1px solid #000}
#garis3{border-bottom:3px solid #000}
#g4{border-right:1px solid #000}
#table {
    font-family: Verdana, Arial, Helvetica, sans-serif; 
    font-size: 10pt;
    border-width: 1px;
    border-style: solid;
    border-color: #000;
    border-collapse: collapse;
    margin: 10px 0px;
}
#table td{
    padding: 0.4em;
    border-right:1px solid #000;
}
</style>
<body onLoad="javascript:print()">
<div id="wrapper">
<div id="cop">
  <img id="logo-kiri" src="../../assets/img/logo_kota_manado.png" alt="Logo Kiri">
  <img id="logo-kanan" src="../../assets/img/logo_damkar.png" alt="Logo Kanan">
  <h2><span style="text-transform:uppercase"><?= $rin['namainstansi']?></span></h2>
  <h1><span style="text-transform:uppercase"><?= $rin['keteranganinstansi']?></span></h1>
  <?= $rin['alamatlengkapinstansi']?> <?= $rin['kodepos']?><br/>Telp. <?= $rin['telp']?> / Call Center : 112 </br>Email. <?= $rin['faks']?>
</div>
<hr>
<div id="kanan">
<?php
$qry = mysqli_query(
    $koneksi,
    "SELECT * 
       FROM sppd,nppt,pegawai,tujuan,golongan 
      WHERE id_sppd='{$_GET['id']}' 
        AND sppd.id_pegawai=pegawai.id_pegawai 
        AND sppd.id_nppt=nppt.id_nppt 
        AND nppt.id_tujuan=tujuan.id_tujuan 
        AND golongan.id_golongan=pegawai.id_golongan"
);
$r = mysqli_fetch_array($qry);
?>
<br>
</div>    
<div id="header">
<h2><u><strong>SURAT PERINTAH PERJALANAN DINAS</strong></u><strong><br />
(SPPD)</strong></h2>
</div>
<br>
<?php
$tglpergi   = tgl_indo($r['tgl_pergi']);
$tglkembali = tgl_indo($r['tgl_kembali']);

echo "<table id='table' width='100%'>
<tr id='garis2'><td>1.</td><td width='50%' id='g4'>Pejabat berwenang yang memberi perintah  </td><td>{$rin['pimpinaninstansi']}</td></tr>
<tr><td>2.</td><td id='g4'> Nama Pegawai yang diperintahkan                                 </td><td>{$r['nama']}</td></tr>
<tr id='garis2'><td></td><td id='g4'> NIP                                                   </td><td>{$r['nip']}</td></tr>
<tr><td>3.</td><td id='g4'>a. Pangkat dan Golongan                                          </td><td>a. {$r['pangkat']} {$r['golongan']}</td></tr>
<tr><td></td><td id='g4'>b. Jabatan                                                         </td><td>b. {$r['jabatan']}</td></tr>
<tr><td></td><td id='g4'>c. Gaji Pokok                                                      </td><td>c.  </td></tr>
<tr id='garis2'><td></td><td id='g4'>d. Tingkat Menurut Peraturan Perjalanan Dinas          </td><td>d.  </td></tr>
<tr id='garis2'><td>4. </td><td id='g4'>Maksud Perjalanan Dinas                             </td><td>{$r['maksud']}</td></tr>
<tr id='garis2'><td>5. </td><td id='g4'>Alat Angkutan Yang di Pergunakan                    </td><td>";
    $value = explode('-', $r['id_transportasi']);
    for ($i = 0; $i < count($value); $i++) {
        $data = $value[$i];
        $sql2 = mysqli_query(
            $koneksi,
            "SELECT * FROM transportasi WHERE id_transportasi='{$data}'"
        );
        $t2 = mysqli_fetch_array($sql2);
        echo "{$t2['transportasi']}  ";
    }
echo "</td></tr>
<tr><td>6. </td><td id='g4'>a. Tempat Berangkat                                             </td><td>a. {$rin['keteranganinstansi']}</td></tr>
<tr id='garis2'><td></td><td id='g4'>b. Tempat Tujuan                                       </td><td>b. {$r['tujuan']}</td></tr>
<tr><td>7. </td><td id='g4'>a. Lamanya Perjalanan Dinas                                     </td><td>a. {$r['lama']} hari</td></tr>
<tr><td></td><td id='g4'>b. Tanggal Berangkat                                               </td><td>b. {$tglpergi}</td></tr>
<tr id='garis2'><td></td><td id='g4'>c. Tanggal Harus Kembali/Tiba Ditempat Baru            </td><td>c. {$tglkembali}</td></tr>
<tr><td>8.</td><td id='g4'>Pengikut                                                         </td><td>Keterangan</td></tr>
<tr><td></td><td id='g4'>1.                                                                 </td><td>1. </td></tr>
<tr><td></td><td id='g4'>2.                                                                 </td><td>2. </td></tr>
<tr id='garis2'><td></td><td id='g4'>3.                                                     </td><td>3. </td></tr>
<tr><td>9. </td><td id='g4'>Pembebanan Anggaran                                             </td><td> </td></tr>
<tr><td></td><td id='g4'>a. Instansi                                                        </td><td>a. {$r['instansi']}</td></tr>
<tr id='garis2'><td></td><td id='g4'>b. Kode Rekening                                       </td><td>b. {$r['mata_anggaran']}</td></tr>
<tr id='garis2'><td>10.</td><td id='g4'>Keterangan Lain-Lain                                </td><td>{$r['keterangan']}</td></tr>
</table>";
?>

<div style="width:300px;float:right;margin-top:15px">
DIKELUARKAN   : <span style="text-transform:uppercase"><?= $rin['kotainstansi']?></span><br>
PADA TANGGAL  : <?= date('d-m-Y')?><br>
<div style="font-weight:bold">
<span style="text-transform:uppercase"><?= $rin['pimpinaninstansi']?></span><br>
<span style="text-transform:uppercase"><?= $rin['keteranganinstansi']?></span>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>
<u><?= $rin['namapimpinaninstansi']?></u><br/>
<span style="text-transform:uppercase"><?= $rin['jabatanpimpinaninstansi']?></span><br/>
NIP. <?= $rin['nippimpinaninstansi']?>
</p>
</div>
</div>

<div style="clear:both;"></div>
<div style="margin-top:100px"></div>
<div id="wrapper">
<?php
echo "<table id='table' width='100%'>
<tr id='garis2'><td width='50%'></td>
<td>SPPD  No   :<br />
    Berangkat dari  :<br />
    (Tempat Kedudukan)  :<br />
    Pada Tanggal       :<br />
    Ke                 :<br /><br />

    <h4>Selaku Pelaksana Teknis Kegiatan</h4>
    <br />
    Nama        :<br />
    Pangkat     :<br />
    NIP         :
</td>
</tr>
<tr id='garis2'>
<td> I Tiba di      :<br />
     Pada Tanggal  :<br />
     Kepala        :<br /><br /><br /><br /><br /><br />
</td>
<td>Berangkat dari :<br />
    Ke             :<br />
    Pada Tanggal   :<br />
    Kepala        :<br /><br /><br /><br /><br />
</td>
</tr>
<tr id='garis2'>
<td> II Tiba di    :<br />
     Pada Tanggal :<br />
     Kepala       :<br /><br /><br /><br /><br /><br />
</td>
<td>Berangkat dari :<br />
    Ke             :<br />
    Pada Tanggal   :<br />
    Kepala       :<br /><br /><br /><br /><br />
</td>
</tr>
<tr id='garis2'>
<td> III Tiba di   :<br />
     Pada Tanggal :<br />
     Kepala       :<br /><br /><br /><br /><br /><br />
</td>
<td>Berangkat dari :<br />
    Ke             :<br />
    Pada Tanggal   :<br />
    Kepala       :<br /><br /><br /><br /><br />
</td>
</tr>
<tr>
<td>IV Tiba kembali di  :{$rin['kotainstansi']} <br />
    (Tempat Kedudukan)  :<br /><br /><br /><br /><br /><br />

    <h4>{$rin['pimpinaninstansi']}
        <br /><br /><br /><br /><br /><br />
        
        <u>{$rin['namapimpinaninstansi']}</u><br />
        {$rin['jabatanpimpinaninstansi']}<br />
        NIP. {$rin['nippimpinaninstansi']}</h4>

</td>
<td>Telah diperiksa, dengan keterangan bahwa<br />
    perjalanan tersebut diatas benar dilakukan<br />
    atas perintah dan semata-mata untuk<br />
    kepentingan jabatan dalam waktu yang<br />
    sesingkat-singkatnya.<br /><br /><br />

    <h4>{$rin['pimpinaninstansi']}
        <br /><br /><br /><br /><br /><br />
        
        <u>{$rin['namapimpinaninstansi']}</u><br />
        {$rin['jabatanpimpinaninstansi']}<br />
        NIP. {$rin['nippimpinaninstansi']}</h4>

</td>
</tr>
</table>";

echo "<table style='border:1px solid #000;width:100%'>
        <tr><td><h4>V CATATAN LAIN</h4></td></tr>
      </table>";
echo "<table style='border:1px solid #000;width:100%'>
        <tr><td>
        <h4>VI PERHATIAN</h4>
        <p>Pejabat yang berwenang menerbitkan SPPD. Pegawai yang melakukan perjalanan dinas,
        para pejabat yang mengesahkan tanggal berangkat/tiba  
        serta Bendaharawan bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila Negara menderita rugi
        akibat kesalahan, kelalaian dan kealpaanya.</p>
        </td></tr>
      </table>";
?>
</div>
</body>