<?php 
include 'fungsi.php';

// mengambil id
$id = cek_data("id");

// cari data berdasarkan id
$query = "SELECT * FROM min WHERE id = '$id'";
$data = mysqli_query(db(), $query);
$nama = mysqli_fetch_assoc($data);
?>

<html>
<head>
    <title>Pengajuan</title>
</head>
<body>
    <h1>Peminjaman Barang</h1>
    <br>
    <form method="get">
        <label> Nama Warga </label>
        <input type="text" name="warga">
        <br>
        <label> pinjam </label> <br>
        <select name="status" placeholder="<?= $nama['stat']; ?>">
            <option value="dipinjam">dipinjam</option>
        </select>
        <br>
        <input type="hidden" name="id" value="<?= $id; ?>">
        <input type="submit" name="dor" value="pinjam">
    </form>
    <a href="index.php">Change of mind?</a>
</body>
</html>