<?php
session_start();
include "../../config/koneksi.php";

$aksi  = "modul/mod_kwitansi/aksi_kwitansi.php";
$print = "modul/mod_kwitansi/cetak.php";

switch ($_GET['act']) {
default:
    $no     = 0;
    $tampil = mysqli_query(
        $koneksi,
        "SELECT * 
           FROM kwitansi
           JOIN pegawai ON kwitansi.id_pegawai = pegawai.id_pegawai"
    );
    ?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-print"></i> Data Kwitansi
        </h1>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fa fa-table"></i> Daftar Data Kwitansi
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr align="center">
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Tujuan</th>
                            <th>Lama</th>
                            <th>Lumpsum</th>
                            <th>Penginapan</th>
                            <th>Transportasi</th>
                            <th>Total</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    while ($t = mysqli_fetch_array($tampil)) {
                        $no++;
                        $lumpsum      = $t['lama'] * $t['lumpsum'];
                        $penginapan   = $t['lama'] * $t['penginapan'];
                        $transportasi = $t['lama'] * $t['transportasi'];
                        $tot          = $lumpsum + $penginapan + $transportasi;
                        $total        = number_format($tot, 0, '', '.');
                    ?>
                        <tr align="center">
                            <td><?= $no ?></td>
                            <td><?= $t['nama'] ?></td>
                            <td><?= $t['tujuan'] ?></td>
                            <td><?= $t['lama'] ?></td>
                            <td><?= $lumpsum ?></td>
                            <td><?= $penginapan ?></td>
                            <td><?= $transportasi ?></td>
                            <td>Rp. <?= $total ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a class="btn btn-primary btn-sm" title="Cetak Data"
                                       target="_blank"
                                       href="<?= $print ?>?module=kwitansi&act=print&id=<?= $t['id_kwitansi'] ?>">
                                        <i class="fa fa-print"></i>
                                    </a>
                                    <?php if ($_SESSION['level'] != "kabag") { ?>
                                    <a class="btn btn-danger btn-sm" title="Hapus Data"
                                       href="<?= $aksi ?>?module=kwitansi&act=hapus&id=<?= $t['id_kwitansi'] ?>"
                                       onclick="return confirm('Apakah anda yakin untuk meghapus data ini')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    break;

case "tambahkwitansi":
    $t = mysqli_fetch_array(
        mysqli_query(
            $koneksi,
            "SELECT *
               FROM sppd
               JOIN pegawai  ON sppd.id_pegawai = pegawai.id_pegawai
               JOIN golongan ON pegawai.id_golongan = golongan.id_golongan
               JOIN nppt     ON sppd.id_nppt = nppt.id_nppt
               JOIN tujuan   ON nppt.id_tujuan = tujuan.id_tujuan
              WHERE id_sppd = '{$_GET['id']}'"
        )
    );
    ?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-print"></i> Data Kwitansi
        </h1>
        <a href="?module=kwitansi" class="btn btn-secondary btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
            <span class="text">Kembali</span>
        </a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-fw fa-plus"></i> Tambah Data Kwitansi
            </h6>
        </div>
        <form method="POST" action="<?= $aksi ?>?module=kwitansi&act=input">
            <div class="card-body">
                <input type="hidden" name="id_pegawai" value="<?= $_GET['id_pegawai'] ?>">
                <input type="hidden" name="id_sppd"     value="<?= $t['id_sppd'] ?>">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Nama</label>
                        <input type="text" value="<?= $t['nama'] ?>" readonly required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Golongan</label>
                        <input type="text" value="<?= $t['golongan'] ?>" readonly required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Tujuan</label>
                        <input type="text" value="<?= $t['tujuan'] ?>" readonly required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Lama Perjalanan</label>
                        <input type="text" value="<?= $t['lama'] ?>" readonly required class="form-control"/>
                    </div>
                    <?php
                    $c = mysqli_query(
                        $koneksi,
                        "SELECT * FROM biaya
                         WHERE id_golongan = '{$t['id_golongan']}'
                           AND id_tujuan LIKE '%{$t['id_tujuan']}%'"
                    );
                    $b            = mysqli_fetch_array($c);
                    $lumpsum      = $t['lama'] * $b['lumpsum'];
                    $penginapan   = $t['lama'] * $b['penginapan'];
                    $transportasi = $t['lama'] * $b['transportasi'];
                    ?>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Lumpsum</label>
                        <input type="text"
                               value="<?= $t['lama'] ?> x <?= $b['lumpsum'] ?>"
                               readonly required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Total Lumpsum</label>
                        <input type="text" value="<?= $lumpsum ?>" required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Penginapan</label>
                        <input type="text"
                               value="<?= $t['lama'] ?> x <?= $b['penginapan'] ?>"
                               readonly required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Total Penginapan</label>
                        <input type="text" value="<?= $penginapan ?>" required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Transportasi</label>
                        <input type="text" value="<?= $transportasi ?>" required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Sudah Diterima Dari</label>
                        <input type="text" name="dari" required class="form-control"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Untuk Pembayaran</label>
                        <input type="text" name="untuk" required class="form-control"/>
                    </div>
                    <input type="hidden" name="tujuan"       value="<?= $t['tujuan'] ?>">
                    <input type="hidden" name="lama"          value="<?= $t['lama'] ?>">
                    <input type="hidden" name="lumpsum"       value="<?= $b['lumpsum'] ?>">
                    <input type="hidden" name="penginapan"    value="<?= $b['penginapan'] ?>">
                    <input type="hidden" name="transportasi"  value="<?= $b['transportasi'] ?>">
                </div>
            </div>
            <div class="card-footer text-right">
                <button name="submit" type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Simpan
                </button>
                <button type="reset" class="btn btn-info">
                    <i class="fa fa-sync-alt"></i> Reset
                </button>
            </div>
        </form>
    </div>
<?php
    break;
}
?>