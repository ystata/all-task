<?php include 'system.php'; ?>

<html>
    <head>
        <title> Kalkulator </title>
    </head>
    <body>
        <h1> Jari - Jari = <?= cek_data("jari"); ?> </h1>
        <h1> Luas = <?= luas_lingkaran("jari"); ?> </h1>
        <hr>
        <form action="" method="get">
            <label for=""> Jari - Jari </label>
            <input type="number" name="jari">
            <br><br>
            <input type="submit" value="jumblahkan">
        </form>
    </body>
</html>