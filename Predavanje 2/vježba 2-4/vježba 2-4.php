<?php
    $a = isset($_POST["a"]) ? $_POST["a"] :"";
    $b = isset($_POST["b"]) ? $_POST["b"] :"";

    $c = (3*$a - $b) / 2;

    echo $c;
?>