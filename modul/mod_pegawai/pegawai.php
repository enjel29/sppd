<?php
session_start();
include "../../config/koneksi.php";

$aksi  = "modul/mod_pegawai/aksi_pegawai.php";
$aksi2 = "modul/mod_pegawai/cetak.php";

function binarySearch($array, $key, $search) {
    $left  = 0;
    $right = count($array) - 1;
    while ($left <= $right) {
        $mid = floor(($left + $right) / 2);
        if ($array[$mid][$key] == $search) {
            return $array[$mid];
        } elseif ($array[$mid][$key] < $search) {
            $left = $mid + 1;
        } else {
            $right = $mid - 1;
        }
    }
    return null;
}

switch ($_GET['act']) {
default:
    // fetch all pegawai joined with golongan
    $tampil = mysqli_query(
        $koneksi,
        "SELECT * FROM pegawai
         JOIN golongan ON pegawai.id_golongan=golongan.id_golongan
         ORDER BY pegawai.nip ASC"
    );

    // load into PHP array
    $data = [];
    while ($row = mysqli_fetch_assoc($tampil)) {
    $data[] = $row;
    }


    // handle search by NIP
    if (isset($_GET['search'])) {
    $search_value = $_GET['search'];
    $result = binarySearch($data, 'nip', $search_value);
    $data = $result ? [$result] : [];

    if (!$result) {
        echo "<div class='alert alert-danger'>Pegawai dengan NIP <strong>$search_value</strong> tidak ditemukan.</div>";
    }
    }

    ?>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-users"></i> Data Pegawai
        </h1>
        <div>
            <a href="?module=pegawai&act=tambahPegawai" class="btn btn-success">
                <i class="fa fa-plus"></i> Tambah Data
            </a>
            <a href="<?=$aksi2?>" target="_blank" class="btn btn-primary">
                <i class="fa fa-print"></i> Cetak Data
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fa fa-table"></i> Daftar Data Pegawai
            </h6>
            <div class="d-flex align-items-center">
                <input type="text" id="search" placeholder="Cari NIP Pegawai" class="form-control mr-2">
                <button id="searchButton" class="btn btn-primary">Cari</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr align="center">
                            <th width="5%">No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Pangkat</th>
                            <th>Golongan</th>
                            <th>Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="employeeTable">
                        <?php
                        $no = 1;
                        foreach ($data as $r) {
                        ?>
                        <tr align="center">
                            <td><?php echo $no ?></td>
                            <td><?php echo $r['nip'] ?></td>
                            <td><?php echo $r['nama'] ?></td>
                            <td><?php echo $r['pangkat'] ?></td>
                            <td><?php echo $r['golongan'] ?></td>
                            <td><?php echo $r['jabatan'] ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="?module=pegawai&act=detailPegawai&id=<?php echo $r['id_pegawai'] ?>"
                                       class="btn btn-success btn-sm" title="Detail Data">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="?module=pegawai&act=editPegawai&id=<?php echo $r['id_pegawai'] ?>"
                                       class="btn btn-warning btn-sm" title="Edit Data">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="<?=$aksi?>?module=pegawai&act=hapus&id=<?php echo $r['id_pegawai'] ?>"
                                       class="btn btn-danger btn-sm" title="Hapus Data"
                                       onclick="return confirm('Apakah anda yakin untuk menghapus data ini')">
                                        <i class="fa fa-trash"></i>
                                    </a>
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

    <script>
    $(document).ready(function() {
        $('#searchButton').on('click', function() {
            const searchValue = $('#search').val();
            if (searchValue) {
                window.location.href = `?module=pegawai&search=${searchValue}`;
            } else {
                window.location.href = '?module=pegawai';
            }
        });
    });
    </script>

<?php
break;

case "tambahPegawai":
?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-users"></i> Data Pegawai
        </h1>
        <a href="?module=pegawai" class="btn btn-secondary btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
            <span class="text">Kembali</span>
        </a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-fw fa-plus"></i> Tambah Data Pegawai
            </h6>
        </div>
        <form method="POST" action='<?=$aksi?>?module=pegawai&act=input'>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">NIP</label>
                        <input type="text" name="nip" required class="form-control" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Nama</label>
                        <input type="text" name="nama" required class="form-control" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Pangkat</label>
                        <input type="text" name="pangkat" required class="form-control" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Golongan</label>
                        <select name="golongan" class="form-control" required>
                            <option value="">--Pilih Golongan--</option>
                            <?php
                            $tampil = mysqli_query($koneksi, "SELECT * FROM golongan");
                            while ($r = mysqli_fetch_array($tampil)) {
                                echo "<option value=\"{$r['id_golongan']}\">{$r['golongan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Jabatan</label>
                        <input type="text" name="jabatan" required class="form-control" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Unit Kerja</label>
                        <input type="text" name="unitkerja" required class="form-control" autocomplete="off"/>
                    </div>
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

case "editPegawai":
    $edit = mysqli_query(
        $koneksi,
        "SELECT * FROM pegawai WHERE id_pegawai='{$_GET['id']}'"
    );
    $r = mysqli_fetch_array($edit);
?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-users"></i> Data Pegawai
        </h1>
        <a href="?module=pegawai" class="btn btn-secondary btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
            <span class="text">Kembali</span>
        </a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-fw fa-edit"></i> Edit Data Pegawai
            </h6>
        </div>
        <form method="POST" action='<?=$aksi?>?module=pegawai&act=update'>
            <input type="hidden" name="id" value="<?=$r['id_pegawai']?>">
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">NIP</label>
                        <input type="text" name="nip" required class="form-control"
                               value="<?=$r['nip']?>" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Nama</label>
                        <input type="text" name="nama" required class="form-control"
                               value="<?=$r['nama']?>" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Pangkat</label>
                        <input type="text" name="pangkat" required class="form-control"
                               value="<?=$r['pangkat']?>" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Golongan</label>
                        <select name="golongan" class="form-control" required>
                        <?php
                        $tampil = mysqli_query($koneksi, "SELECT * FROM golongan");
                        while ($g = mysqli_fetch_array($tampil)) {
                            $sel = $r['id_golongan']==$g['id_golongan'] ? ' selected':'';  
                            echo "<option value=\"{$g['id_golongan']}\"{$sel}>{$g['golongan']}</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Jabatan</label>
                        <input type="text" name="jabatan" required class="form-control"
                               value="<?=$r['jabatan']?>" autocomplete="off"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Unit Kerja</label>
                        <input type="text" name="unitkerja" required class="form-control"
                               value="<?=$r['unitkerja']?>" autocomplete="off"/>
                    </div>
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

case "detailPegawai":
    $detail = mysqli_query(
    $koneksi,
    "SELECT pegawai.*, golongan.golongan 
     FROM pegawai 
     LEFT JOIN golongan ON pegawai.id_golongan = golongan.id_golongan 
     WHERE pegawai.id_pegawai = '{$_GET['id']}'"
);
$r = mysqli_fetch_array($detail);

?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-fw fa-users"></i> Data Pegawai
        </h1>
        <a href="?module=pegawai" class="btn btn-secondary btn-icon-split">
            <span class="icon text-white-50"><i class="fas fa-arrow-left"></i></span>
            <span class="text">Kembali</span>
        </a>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-fw fa-eye"></i> Detail Data Pegawai
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">NIP</label>
                    <p><?=$r['nip']?></p>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Nama</label>
                    <p><?=$r['nama']?></p>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Pangkat</label>
                    <p><?=$r['pangkat']?></p>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Golongan</label>
                    <p><?=$r['golongan']?></p>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Jabatan</label>
                    <p><?=$r['jabatan']?></p>
                </div>
                <div class="form-group col-md-6">
                    <label class="font-weight-bold">Unit Kerja</label>
                    <p><?=$r['unitkerja']?></p>
                </div>
            </div>
        </div>
    </div>
<?php
break;
}
?>