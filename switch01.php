<?php
$angkaB1n = date("n");
switch($angkaB1n) {
    case 1 : $namaB1n = "Januari"; break;
    case 2 : $namaB1n = "Pebruari"; break;
    case 3 : $namaB1n = "Maret"; break;
    case 4 : $namaB1n = "April"; break;
    case 5 : $namaB1n = "Mei"; break;
    case 6 : $namaB1n = "Juni"; break;
    case 7 : $namaB1n = "Juli"; break;
    case 8 : $namaB1n = "Agustus"; break;
    case 9 : $namaB1n = "September"; break;
    case 10 : $namaB1n = "Oktober"; break;
    case 11 : $namaB1n = "November"; break;
    case 12 : $namaB1n = "Desember"; break;
}
echo "Sekarang bulan: " . $namaB1n;
?>