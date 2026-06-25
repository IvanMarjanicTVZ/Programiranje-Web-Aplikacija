<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 4-1</title>
        <style>
            form {
                display: flex;
                flex-direction: column;
                width: 10vw;
            }
        </style>
    </head>

    <body>
        <form action="" method="post">
            <p>Označi vozilo:</p>
            <label for="audi">Audi</label>
            <input type="radio" name="cars" value="audi">
            <label for="bmw">BMW</label>
            <input type="radio" name="cars" value="bmw">
            <label for="renault">Renault</label>
            <input type="radio" name="cars" value="renault">
            <label for="citroen">Citroen</label>
            <input type="radio" name="cars" value="citroen">
            <br><br>
            <input type="submit" value="POŠALJI">
        </form>
    </body>

</html>

<?php
$mark = isset($_POST["cars"]) ? $_POST["cars"] :"";
echo $mark;
?>