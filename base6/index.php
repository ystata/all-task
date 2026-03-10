<?php include 'db.php'; ?>

<html>
    <head>
        <title> mengambil data dari database </title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1> daftar guru </h1>
        <a href="tambah.php"> Tambah guru </a>
        <table border=1>
            <?php 
            // query = permintaan, kita minta data ke db
            $data = mysqli_query(
                $db,
                "SELECT * FROM jadwal"
            );

            // cara mengambil data sesuai kolom
            foreach ($data as $item){
                ?>
            <tr>
                <td> <?= $item['no']?> </td>
                <td> <?= $item['nama_guru']?> </td>
                <td> <?= $item['mata_pelajaran']?> </td>
                <td> <?= $item['hari']?> </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </body> 
</html>