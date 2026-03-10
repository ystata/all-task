<?php

// menyambungkan database ke php
$db = mysqli_connect(
    "localhost", // ip hosting
    "root", // username
    "", // password
    "xpplg_1", //db name
);
if ($db->connet_errno == 0){
    echo "connected"
}else{
    echo "problem"
}

?>