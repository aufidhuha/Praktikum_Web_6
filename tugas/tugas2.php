<?php

#fungsi array 1: array_search
echo "<strong>Fungsi 1 array_search (mencari nilai array yang ingin kita cari menghasilkan nilai posisi index) : </strong> <br>";

echo "Nama kota di Indonesia : <br>";
$kota = array("Jakarta", "Bandung", "Surabaya", "Yogyakarta", "Semarang");

foreach ($kota as $value) {
    # code...
     echo "$value<br>";
}

$cari = array_search("Surabaya", $kota);
echo "Kota Surabaya ada di index: " . $cari;

$cari = array_search("Yogyakarta", $kota);
echo "<br>Kota Yogyakarta ada di index: " . $cari;

echo "<br><br>";

#fungsi array 2: array_slice
echo "<strong>Fungsi 2 array_slice (memotong nilai array yang ingin kita tampilkan) : </strong> <br>";

$bilangan = [100, 200,  300, 400, 500, 600, 700, 800];

echo "Array sebelum array_slice : <br>";
foreach ($bilangan as $value) {
    # code...
    echo "$value ";
}

$ambil_array = array_slice($bilangan, 2 ,3);
echo "<br>Array setelah array_slice : <br>";
foreach ($ambil_array as $value) {
    # code...
    echo "$value ";
}

echo "<br><br>";

#fungsi array 3: array_splice
echo "<strong>Fungsi 3 array_splice (mengganti nilai array yang kita inginkan) : </strong> <br>";

$angka = [10, 20, 30, 40, 50];

echo "Array sebelum array_splice : <br>";
foreach ($angka as $value) {
    # code...
    echo "$value ";
}

echo "<br>Array sebelum array_slice : <br>";
array_splice($angka, 1, 1, 100);
foreach ($angka as $value) {
    # code...
    echo "$value ";
}

echo "<br><br>";

#fungsi array 4: array_unique
echo "<strong>Fungsi 4 array_unique (menghapus nilai array yang duplikat) : </strong> <br>";

$array_duplikat = [10, 20, 30, 20, 40, 50, 10, 60];

echo "Array sebelum array_unique : <br>";
foreach ($array_duplikat as $value) {
    # code...
    echo "$value ";
}

echo "<br>Array setelah array_unique : <br>";
$nilai_unik = array_unique($array_duplikat);
foreach ($nilai_unik as $value) {
    # code...
    echo "$value ";
}

echo "<br><br>";

#fungsi array 5: array_values
echo "<strong>Fungsi 5 array_values (mengambil nilai value array tanpa menampilkan key) : </strong> <br>";

$array_val = [
    "Negara" => "Indonesia",
    "Provinsi" => "Jawa Timur",
    "Kabupaten" => "Nganjuk",
    "Kecamatan" => "Ngronggot"
];

echo "Array sebelum array_values : <br>";
foreach ($array_val as $key => $value) {
    # code...
    echo "$key => $value <br>";
}

$nilai = array_values($array_val);
echo "<br>Array setelah array_values : <br>";
foreach ($nilai as $value) {
    # code...
    echo "$value <br>";
}