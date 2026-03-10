<?php
include 'connect.php';

mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);

// tipe data list 1 dimensi
$jadwal = [
    "inggris",
    "dpplg1",
    "seni musik",
    "ipas",
    "kriminologi",
];

$buah = [
    ["kiwi", "melon", "anggur ijo"],
    ["pear", "apel", "lengkeng"],
];

// kiwi
// melon
// anggur ijo

echo $buah[0][0];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";

for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}
?>

<html>
    <head>
        <title> mengambil data dari database </title>
    </head>
    <body>

    </body>
</html>
