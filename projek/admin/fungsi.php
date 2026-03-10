<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",//jika anda menggunakan xampp, kosongkan ""
        "inven"
    );
    if($koneksi->connect_errno == 1){
        return $koneksi->connect_error;
    }else{
        return $koneksi;
    }
}

function tampil(){
    $query = "SELECT * FROM min";
    // koneksinya, perintahnya
    $data = mysqli_query(db(), $query);
    return $data;
}

function tambah($nama_barang, $jumlah, $status){
    $query = "INSERT INTO min (nama_barang, jumlah, stat) VALUES ('$nama_barang', '$jumlah', '$status')";

    mysqli_query(db(), $query);
    ?>
    <script>
            alert('Data telah ditambah!');
            location.href='index.php';
    </script>
    <?php
}

function rubah($id, $data_baru) {
    $query = "UPDATE min SET stat = '$data_baru' WHERE id = '$id'";
    mysqli_query(db(), $query);
    ?>
    <script>
        alert('Status berhasil diubah!');
        location.href='index.php';
    </script>"
    <?php
}

if(cek_data("dor") == "Submit"){
    tambah(
        cek_data("nama_barang"),
        cek_data("jumlah"),
        cek_data("status")
    );
}else if(cek_data("ubah") == "tersedia"){
    rubah(cek_data("id"), "tersedia");
}
?>