<?php
    $num = isset($_POST["num"]) ? $_POST["num"] : "";
    $ran = rand(1,9);
    $message = "";
    $theme = "";

    if ($num == $ran) {
        $theme = "button-right";
        $message = "Pogodak, probaj ponovno!";
    } else {
        $theme = "button-wrong";
        $message = "Krivo, probaj ponovno!";
    }
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 3-1</title>

        <style>
            #button-right {
                background-color: green;
                padding: 10px;
                color: white;
                width: fit-content;
            }

            #button-wrong {
                background-color: salmon;
                padding: 10px;
                color: white;
                width: fit-content;
            }
        </style>
    </head>

    <body>
        <h3>Igra (pogodi broj)</h3>
        <form action="" method="post">
            <label for="num">Upiši jedan broj od 1 do 9 </label>
            <input type="number" name="num">
            <br>
        </form>

        <br>

        <div id="<?php echo($theme); ?>">
            <?php echo($message); ?>
        </div>

        <p>Zamišljeni broj je <?php echo($ran); ?></p>
    </body>

</html>

