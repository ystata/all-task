<?php include 'fungsi.php'; ?>
<html>
    <head>
        <title>Inventaris</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Inventaris Barang Balai Warga</h1>
        <hr>
        <table border="1">
            <tr>
                <th>No. </th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th colspan="2">Status</th>
            </tr>
            <?php
            $num = 1;
            foreach(tampil() as $z){
            ?>
            <tr>
                <td><?= $num; ?></td>
                <td><?= $z['nama_barang']; ?></td>
                <td><?= $z['jumlah']; ?></td>
                <td><?= $z['stat']; ?></td>
                <td>
                    <?php if($z['stat'] == "tersedia"){ ?>
                    <a href="pengajuan.php?id=<?= $z['id']; ?>">mengajukan</a>
                    <?php } else { ?>
                        Sedang Dipinjam
                    <?php } ?>
                </td>
            </tr>
            <?php
            $num++;
            } ?>
        </table>
    </body>
</html>