<?php

// Mengambil angka hari saat ini (1 = Senin, 7 = Minggu)
$hari = date("N");

// Struktur kendali SWITCH
switch ($hari) {
    case 1:
        $namaHari = "Senin";
        break;
    case 2:
        $namaHari = "Selasa";
        break;
    case 3:
        $namaHari = "Rabu";
        break;
    case 4:
        $namaHari = "Kamis";
        break;
    case 5:
        $namaHari = "Jumat";
        break;
    case 6:
        $namaHari = "Sabtu";
        break;
    case 7:
        $namaHari = "Minggu";
        break;
    default:
        $namaHari = "Hari tidak diketahui";
}

// Array nama bulan Indonesia
$bulan = [
    1 => "Januari",
    2 => "Februari",
    3 => "Maret",
    4 => "April",
    5 => "Mei",
    6 => "Juni",
    7 => "Juli",
    8 => "Agustus",
    9 => "September",
    10 => "Oktober",
    11 => "November",
    12 => "Desember"
];

// Mengambil tanggal, bulan, dan tahun
$tanggal = date("d");
$namaBulan = $bulan[date("n")];
$tahun = date("Y");

// Output
echo "Hari ini $namaHari, $tanggal $namaBulan $tahun";

?>