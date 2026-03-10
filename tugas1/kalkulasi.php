<?php

// $a = 9;
// ternary operator
// echo ($a == 10) ? "angka sepuluh" : "bukan angka sepuluh";
// if($a == 10){
//     echo "angka sepuluh";
// }else{
//     echo "bukan angka sepuluh";
// }

$rp = $dl = $bt = $yn = 0;

function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
}

// fungsi
function krp($rupiah){
    global $rp,$dl,$bt,$yn;
    $rp = $rupiah;
    $dl = $rupiah * 0.00059;
    $bt = $rupiah * 0.0018;
    $yn = $rupiah * 0.0093;
}

function kdl($dollar){
    global $rp,$dl,$bt,$yn;
    $rp = $dollar * 16.971;
    $dl = $dollar;
    $bt = $dollar * 31.20;
    $yn = $dollar * 158.46;
}

function kbt($baht){
    global $rp,$dl,$bt,$yn;
    $rp = $baht * 545.43;
    $dl = $baht * 0.032;
    $bt = $baht;
    $yn = $baht * 5.09;
}

function kyn($yen){
    global $rp,$dl,$bt,$yn;
    $rp = $yen * 107.19;
    $dl = $yen * 0.0063;
    $bt = $yen * 0.20;
    $yn = $yen;
}

// logika
if(cek_data("dor") == "rp"){
    krp(cek_data("rupiah"));
}elseif(cek_data("dor") == "dl"){
    kdl(cek_data("dollar"));
}elseif(cek_data("dor") == "bt"){
    kbt(cek_data("baht"));
}elseif(cek_data("dor") == "yn"){
    kyn(cek_data("yen"));
}

?>