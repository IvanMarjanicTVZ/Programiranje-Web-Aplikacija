<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 15</title>
        <style>
            form {
                display: flex;
                flex-direction: column;
            }
        </style>
    </head>

    <body>
        <form action="" method="post">
            <label for="name">Ime:</label>
            <input name="name" type="text">
            <label for="surname">Prezime:</label>
            <input name="surname" type="text">
            <input type="submit" value="Pretraži">
        </form>
    </body>

</html>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$basename = "users";

$dbc = mysqli_connect($servername, $username, $password, $basename) or die('Error connecting to MySQL server.'.mysqli_error());
mysqli_set_charset($dbc, "utf8");

$name = isset($_POST["name"]) ? $_POST["name"] :"";
$surname = isset($_POST["surname"]) ? $_POST["surname"] :"";

$query = "SELECT ime, prezime FROM users WHERE ime='$name' OR prezime='$surname'";
$result = @mysqli_query($dbc, $query);

while($row = @mysqli_fetch_array($result)) {
    print "<p>". $row['ime'] . " <span>" . $row['prezime'] . "</span></p>";
}

mysqli_close($dbc);
?>