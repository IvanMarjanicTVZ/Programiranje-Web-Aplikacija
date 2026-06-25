<?php
    $a = isset($_POST["first"]) ? $_POST["first"] : 0;
    $b = isset($_POST["second"]) ? $_POST["second"] : 0;

    $avg = ($a + $b) / 2;
    $grade = round($avg);

    $message = "";

    if ($a >= 1 && $a <= 5 && $b >= 1 && $b <= 5) {
        if ($a == 1) {
            $grade = 1;
            $message = "Trebate ispraviti I. kolokvij!";
        } else if ($b == 1) {
            $grade = 1;
            $message = "Trebate ispraviti II. kolokvij!";
        }
    } else {
        $message = "Pogreška: Brojevi nisu ispravni!";
        $avg = "Krivi unos";
        $grade = "Krivi unos";
    }
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 3-3</title>
        <link rel="stylesheet" href="vježba 3-3.css">
    </head>

    <body>
        <div id="body">
            <div id="form-div">
                <form action="" method="post">
                    <label for="first">Unos ocjene I. kolokvija:</label>
                    <br>
                    <input type="number" name="first">
                    <br>
                    <label for="second">Unos ocjene II. kolokvija:</label>
                    <br>
                    <input type="number" name="second">
                    <br><br>
                    <input type="submit" value="Unesi">
                </form>
            </div>

            <p><?php echo($message); ?></p>
            <div id="result-div">
                <p>Prosjek je: <?php echo($avg); ?></p>
                <p>Konačna ocjena je: <?php echo($grade); ?></p>
            </div>
        </div>
    </body>

</html>