<?php
function ducan ($stanje = "otvoren") {
    echo"Ducan je $stanje";
}

$date = new DateTime();
$day = $date->format("N");
$hours = new DateTime();
$hour = $hours->format("G");

if ($day == 7) {
    ducan("zatvoren");
} else if ($day == 6) {
    if ($hour >= 9 && $hour <= 14) {
        ducan("otvoren");
    } else {
        ducan("zatvoren");
    }
} else {
    if ($hour >= 8 && $hour <= 20) {
        ducan("otvoren");
    } else {
        ducan("zatvoren");
    }
} 
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 4-2</title>
    </head>

</html>