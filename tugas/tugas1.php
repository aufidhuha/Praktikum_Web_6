<?php 

$tahun_merdeka = array(
    "Indonesia" => "1945",
    "Amerika" => "1776",
    "Rusia" => "1992",
    "Malaysia" => "1957",
    "Singapura" => "1965",
    "Perancis" => "1789",
    "Denmark" => "1849",
    "Swiss" => "1648"
);

echo "<strong>Tampilan awal array : </strong><br>";
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "$negara merdeka pada $tahun <br>";
}

echo "<br>";

echo "<strong>Mengurutkan array ascending berdasarkan value : </strong><br>";
asort($tahun_merdeka);
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "$negara merdeka pada $tahun <br>";
}

echo "<br>";

echo "<strong>Mengurutkan array ascending berdasarkan key: </strong><br>";
ksort($tahun_merdeka);
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "$negara merdeka pada $tahun <br>";
}

echo "<br>";

echo "<strong>Mengurutkan array descending berdasarkan value: </strong><br>";
arsort($tahun_merdeka);
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "$negara merdeka pada $tahun <br>";
}

echo "<br>";

echo "<strong>Mengurutkan array descending berdasarkan key: </strong><br>";
krsort($tahun_merdeka);
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "$negara Descending tahun : $tahun <br>";
}


echo "<br>";

echo "<strong>Mengurutkan array descending berdasarkan value: </strong><br>";
rsort($tahun_merdeka);
foreach ($tahun_merdeka as $negara => $tahun) {
    # code...
    echo "Descending tahun : $tahun <br>";
}
