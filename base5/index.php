<!-- how to use looping for, for list -->

<?php

// syntax = tata cara ngoding dengan benar
// for(start from, rules, steps)
// cara operator assignment
// variable = variable + berapa
// variable+=berapa
// variable++ (khusus untuk 1 saja)

// waran 
$cerah = ["merah", "kunining", "biru"];
$gelap = ["hitam", "coklat", "ungu"];

// tipe data map
$jadwal = [
    "no" => 1,
    "nama" => "Pak Geza",
    "pelajaran" => "BK",
    "hari" => "kamis"
];

echo $jadwal['pelajaran'], "<br>";

for ($a = 1; $a < 6; $a++){
    echo $a;
    echo "<br>";
};

?>