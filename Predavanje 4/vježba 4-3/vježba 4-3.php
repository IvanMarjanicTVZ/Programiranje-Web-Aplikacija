<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 4-3</title>
    </head>

    <body>
        <form action="" method="post">
            <label for="niz">Ulazni niz:</label>
            <input type="text" name="niz">
            <input type="submit" value="ispiši broj riječi">
        </form>
    </body>

</html>

<?php
$str = isset($_POST["niz"]) ? $_POST["niz"] : "";
$num = str_word_count($str, 0);
echo "Ulazni niz: $str. Sadrži $num riječi";
?>