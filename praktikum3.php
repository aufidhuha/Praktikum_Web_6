<?php

$pegawai = array("Lina", "Arni", "Jona", "Punjabi", "Marcus", "Marlin");

echo "<strong>Sebelum diurutkan</strong><br>";

foreach($pegawai as $data => $nama){
    echo "$data : $nama <br>";
}


echo "<br><strong>Setelah diurutkan</strong><br>";

sort($pegawai);
foreach($pegawai as $data => $nama){
    echo "$data : $nama <br>";
}