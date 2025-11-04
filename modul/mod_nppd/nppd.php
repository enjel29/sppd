<?php
$aksi  = "modul/mod_nppd/aksi_nppd.php";
$print = "modul/mod_nppd/cetak.php";
$act   = $_GET['act'];

switch ($_GET['act']) {
default:
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-fw fa-envelope-open"></i> Data NPPD (Nota Permintaan Perjalanan Dinas)
    </h1>
    <a href="?module=tambahnppd" class="btn btn-success">
        <i class="fa fa-plus"></i> Tambah Data
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-warning">
            <i class="fa fa-table"></i> Daftar Data NPPD
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr align="center">
                        <th width="5%">No</th>
                        <th>Penugasan Kepada</th>
                        <th>Golongan</th>
                        <th>Tujuan</th>
                        <th>Maksud Perjalan Dinas</th>
                        <th>Tgl Pergi s/d Tgl Kembali</th>
                        <th>Lama</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no     = 1;
                $tampil = mysqli_query(
                    $koneksi,
                    "SELECT * FROM nppt,tujuan
                     WHERE nppt.id_tujuan=tujuan.id_tujuan
                     ORDER BY id_nppt DESC"
                );
                while ($r = mysqli_fetch_array($tampil)) {
                    $value = explode('-', $r['id_pegawai']);
                ?>
                    <tr align="center">
                        <td class="align-middle"><?php echo $no; ?></td>
                        <td class="align-middle" align="left">
                        <?php
                        $nomer = 0;
                        foreach ($value as $data) {
                            $nomer++;
                            $sql = mysqli_query(
                                $koneksi,
                                "SELECT * FROM pegawai,golongan
                                 WHERE pegawai.id_golongan=golongan.id_golongan
                                   AND pegawai.id_pegawai='{$data}'"
                            );
                            $t = mysqli_fetch_array($sql);
                            echo "{$nomer}. {$t['nama']}<br/>";
                        }
                        ?>
                        </td>
                        <td class="align-middle">
                        <?php
                        $nomer = 0;
                        foreach ($value as $data) {
                            $nomer++;
                            $sql = mysqli_query(
                                $koneksi,
                                "SELECT * FROM pegawai,golongan
                                 WHERE pegawai.id_golongan=golongan.id_golongan
                                   AND pegawai.id_pegawai='{$data}'"
                            );
                            $t = mysqli_fetch_array($sql);
                            echo "{$t['golongan']}<br/>";
                        }
                        ?>
                        </td>
                        <td class="align-middle"><?php echo $r['tujuan']; ?></td>
                        <td class="align-middle"><?php echo $r['maksud']; ?></td>
                        <td class="align-middle">
                            <?php echo $r['tgl_pergi']; ?> s/d <?php echo $r['tgl_kembali']; ?>
                        </td>
                        <td class="align-middle"><?php echo $r['lama']; ?> hari</td>
                        <td class="align-middle">
                        <?php
                        if ($r['status'] === 'Y') {
                            echo '<a class="btn btn-success btn-sm" title="Data Terverifikasi"><i class="fa fa-check"></i></a>';
                        } else {
                            if ($_SESSION['level'] === "kabag") {
                                echo '<a href="'.$aksi.'?module=nppd&act=editstatus&id='.$r['id_nppt'].'&status=Y" class="btn btn-primary btn-sm" title="Terima Pengajuan"><i class="fa fa-check"></i></a>';
                            } else {
                                echo '<a class="btn btn-warning btn-sm" title="Data Belum Disetujui"><i class="fa fa-clock"></i></a>';
                            }
                        }
                        ?>
                        </td>
                        <td class="align-middle">
                            <div class="btn-group" role="group">
                                <a target="_blank" href="<?=$print?>?module=nppd&act=print&id=<?php echo $r['id_nppt']; ?>" class="btn btn-primary btn-sm" title="Cetak Data"><i class="fa fa-print"></i></a>
                                <a href="?module=nppd&act=editnppd&id=<?php echo $r['id_nppt']; ?>" class="btn btn-warning btn-sm" title="Edit Data"><i class="fa fa-edit"></i></a>
                                <a href="<?=$aksi?>?module=nppd&act=hapus&id=<?php echo $r['id_nppt']; ?>" class="btn btn-danger btn-sm" title="Hapus Data" onclick="return confirm('Apakah anda yakin untuk meghapus data ini')"><i class="fa fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php
                    $no++;
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
break;

case "editnppd":
    $edit = mysqli_query(
        $koneksi,
        "SELECT * FROM nppt WHERE id_nppt='{$_GET['id']}'"
    );
    $r    = mysqli_fetch_array($edit);
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-fw fa-envelope-open"></i> Data NPPD (Nota Permintaan Perjalanan Dinas)
    </h1>
    <a href="?module=nppd" class="btn btn-secondary btn-icon-split">
        <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
        <span class="text">Kembali</span>
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-fw fa-edit"></i> Edit Data NPPD</h6>
    </div>

    <form method="POST" action="<?=$aksi?>?module=nppd&act=update">
        <div class="card-body">
            <div class="row">
                <input type="hidden" name="id" value="<?=$r['id_nppt']?>">

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Pilih Pegawai</label>
                    <select name="id_pegawai[]" required class="form-control selectpicker" multiple>
                    <?php
                        $id2 = explode('-', $r['id_pegawai']);
                        $tam1 = mysqli_query($koneksi, "SELECT * FROM pegawai");
                        while ($k = mysqli_fetch_array($tam1)) {
                            $sel = in_array($k['id_pegawai'], $id2) ? ' selected' : '';
                            echo "<option value='{$k['id_pegawai']}'{$sel}>{$k['nama']}</option>";
                        }
                    ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Pilih Lokasi Tujuan</label>
                    <select name="tujuan" required class="form-control">
                    <?php
                        $tujuans = mysqli_query($koneksi, "SELECT * FROM tujuan");
                        if ($r['id_tujuan'] == 0) {
                            echo "<option value='' selected>--Pilih Lokasi Tujuan--</option>";
                        }
                        while ($w = mysqli_fetch_array($tujuans)) {
                            $sel = $r['id_tujuan'] == $w['id_tujuan'] ? ' selected' : '';
                            echo "<option value='{$w['id_tujuan']}'{$sel}>{$w['tujuan']}</option>";
                        }
                    ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Maksud Tujuan Perjalanan</label>
                    <input type="text" name="maksud" value="<?=$r['maksud']?>" required class="form-control"/>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Jenis Transportasi</label>
                    <select name="id_transportasi[]" required class="form-control selectpicker" multiple>
                    <?php
                        $id2 = explode('-', $r['id_transportasi']);
                        $trans = mysqli_query($koneksi, "SELECT * FROM transportasi");
                        while ($k = mysqli_fetch_array($trans)) {
                            $sel = in_array($k['id_transportasi'], $id2) ? ' selected' : '';
                            echo "<option value='{$k['id_transportasi']}'{$sel}>{$k['transportasi']}</option>";
                        }
                    ?>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tanggal Pergi</label>
                    <input type="date" name="tgl_pergi" id="tgl_pergi" value="<?=$r['tgl_pergi']?>" required class="form-control"/>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Tanggal Pulang</label>
                    <input type="date" name="tgl_kembali" id="tgl_kembali" value="<?=$r['tgl_kembali']?>" required class="form-control"/>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Lama Perjalanan</label>
                    <input type="text" name="lama" value="<?=$r['lama']?>" required class="form-control"/>
                </div>
            </div>
        </div>
        <div class="card-footer text-right">
            <button name="submit" type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update</button>
            <button type="reset" class="btn btn-info"><i class="fa fa-sync-alt"></i> Reset</button>
        </div>
    </form>
</div>

<?php
break;
}
?>