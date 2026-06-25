<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 4-3</title>
    </head>

    <body>
        <form action="" method="post">
            <label for="num">Unesite broj:</label>
            <input type="number" name="num">
            <input type="submit" value="Unesi">
        </form>
    </body>

</html>

<?php
$num = isset($_POST["num"]) ? $_POST["num"] : "";

if ($num > 1 && $num % 1 == 0 && $num % $num == 0) {
    echo "Broj $num je prost broj. ";
} else echo "Broj $num nije prost broj. ";

echo "Prosti brojevi do 100 su: ";

for ($i = 1; $i < 100; $i++) {
    if ($i > 1 && $i % 1 == 0 && $i % $i == 0) {
        echo "$i ";
    }
}
?>