<?php
    $a = isset($_POST["first"]) ? $_POST["first"] : "";
    $b = isset($_POST["second"]) ? $_POST["second"] : "";
    $operator = isset($_POST["operator"]) ? $_POST["operator"] : "";
    $res = "";

    switch ($operator) {
        case "+":
            $res = $a + $b;
            break;
        case "-":
            $res = $a - $b;
            break;
        case "*":
            $res = $a * $b;
            break;
        case "/":
            $res = $a / $b;
            break;
        default:
            echo "Error";
    }
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 3-2</title>
    </head>

    <body>
        <h4>Kalkulator</h4>

        <form action="" method="post">
            <label for="first">Upiši prvi broj </label>
            <input type="number" name="first">
            <br>
            <label for="second">Upiši drugi broj </label>
            <input type="number" name="second">
            <br>
            <br>
            <input type="submit" name="operator" value="+">
            <input type="submit" name="operator" value="-">
            <input type="submit" name="operator" value="*">
            <input type="submit" name="operator" value="/">
        </form>

        <p>Rezultat je: <?php echo($res); ?></p>
        
    </body>

</html>