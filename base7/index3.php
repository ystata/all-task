<?php
function cek_data($data){
    if(isset($_GET[$data])== true){
        return $_GET[$data];
    }else{
        return "data mei you";
    }
}

?>

<html>
    <head>
        <title>USK Pass Test</title>
        <style>
            .bapak{
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .nama .nilai .lulus{
                display: flex;
                gap: 5px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <!-- sipakan 2 input -->
        <!-- 1. input nama -->
        <!-- 2. input nilai -->
        <!-- nama gak perlu pake logic, kktp nilai 80 keatas -->
        <!-- menggunakan (function, parameter, return, isset) -->
        
        <h1> <?php echo cek_data('nama'); ?> </h1>
        <h1> <?php 
            if (cek_data('nilai') == "data mei you"){
                echo "data mei you";
            }
            else if(cek_data('nilai') >= 80){
                if(cek_data('nilai') > 100){
                    echo "Yeuh dasar aneh";
                }else{
                    echo "ANDA LULUS! nilai anda adalah ";
                    echo cek_data('nilai');
                }
            }else{
                echo "ANDA TIDAK LULUS! Nilai anda adalah";
                echo cek_data('nilai');
            }
        ?> </h1>
        <hr>
        <form action="" method="get">
            <div class="bapak">
                <div class="nama">
                    <label for=""> Nama Lengkap </label>
                    <input type="text" name="nama">
                </div>
                <div class="nilai">
                    <label for=""> Nilai </label>
                    <input type="number" name="nilai">
                </div>
                <div class="lulus">
                    <input type="submit" value="Cek Lulus">
                </div>
            </div>
        </form>
    </body>
</html>