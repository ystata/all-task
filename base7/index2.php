<?php 

function angka(){
    echo 17; // echo itu hannya menampilkan
}

function angka1(){
    return 17; // return itu berisi 17
}

$umur = 17;
// angka1 jadi variable yang isinya 17
if ($umur >= 17){
    echo "KTP";
}else{
    echo "Tidak punya KTP";
}

function cek_data($target){
    if(isset($_GET[$target]) == true){
        echo $_GET[$target];
    }else{
        echo "data belum ada!";
    }
}


?>

<html>
    <head>
        <title>Isset</title>
    </head>
    <body>
        <h1> Isset </h1>
        <h3> Isset = apakah sudah di set? </h3>
        <hr>
        <h1>
            <?php cek_data('nama'); ?>
        </h1>
        <h1>
            <?php cek_data('umur'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label for="">Nama</label>
            <input type="text" name="nama">
            <label for="">Umur</label>
            <input type="number" name="umur">
            <input type="submit" value="kirim">
        </form>
    </body>
</html>