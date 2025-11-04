<?php
include "../../config/koneksi.php";

$jumlah_pegawai = 10; // Jumlah pegawai yang ingin dibuat
$start_index = 6; // Mulai dari NIP 000006

for ($i = $start_index; $i < $start_index + $jumlah_pegawai; $i++) {
    // Generate data pegawai secara acak
    $nip = str_pad($i, 6, "0", STR_PAD_LEFT); // Format NIP menjadi 6 digit dengan leading zeros
    $nama = "Pegawai ".$i;
    $pangkat = "Pangkat ".$i;
    $golongan = rand(1, 4); // Contoh: Golongan acak antara 1 dan 4
    $jabatan = "Jabatan ".$i;
    $unitkerja = "Unit Kerja ".$i;

    // Query untuk memasukkan data pegawai ke database
    $query = "INSERT INTO pegawai(nip, nama, pangkat, id_golongan, jabatan, unitkerja, username, password) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $password = $nip; // Contoh sederhana, pastikan menggunakan metode hash yang aman
    $stmt->bind_param('sssiisss', $nip, $nama, $pangkat, $golongan, $jabatan, $unitkerja, $nip, $password);
    $stmt->execute();
    $stmt->close();
}

echo "Input data pegawai selesai.";
?>
