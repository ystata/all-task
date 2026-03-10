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
        "root", //jika anda menggunakan xampp, kosongkan ""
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
    $data = mysqli_query(db(), $query);
    return $data;
}

function rubah($id, $data_baru) {
    $query = "UPDATE min SET stat = '$data_baru' WHERE id = '$id'";
    $data = mysqli_query(db(), $query);
    ?>
    <script>
        alert("Peminjaman telah diterima!");
        location.href = "index.php";
    </script>
    <?php
}

if(cek_data("dor") == "pinjam"){
    rubah(cek_data("id"), cek_data("status"));
}

?>