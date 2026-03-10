<?php include 'fungsi.php'; ?>
<html>
    <head>
        <title>Inventaris</title>
    </head>
    <body>
        <h1>Penambahan barang</h1>
            <form method="get">
                <label> Nama Barang </label>
                <input type="text" name="nama_barang">
                <br>
                <label> Jumlah </label>
                <input type="number" name="jumlah">
                <br>
                <label> Status </label>
                <select name="status">
                    <option value="tersedia"> Tersedia </option>
                </select>
                <br>
                <input type="submit" name="dor" value="Submit">
            </form>
        <hr>
        <table border="1">
            <tr>
                <th>No. </th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th colspan="2">Status</th>
                <th>Action</th>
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
                <?php if($z['stat'] == "dipinjam"){ ?>
                    <a href="index.php?ubah=tersedia&id=<?= $z['id']; ?>">
                        tersedia
                    </a>
                <?php } else { ?>
                    belum dipinjam
                <?php } ?>
                </td>
                <td><a href="hapus.php?id=<?= $z['id']; ?>">Hapus</a></td>
            </tr>
                <?php
                $num++;
                } ?>
        </table>
    </body>
</html>