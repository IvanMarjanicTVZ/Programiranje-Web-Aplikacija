<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 17</title>
    </head>

</html>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$basename = "vjezba16";

$dbc = mysqli_connect($servername, $username, $password, $basename) or die('Error connecting to MySQL server.'.mysqli_error());
mysqli_set_charset($dbc, "utf8");

$query = "SELECT * FROM users LEFT JOIN country ON country.country_code=users.country_code";
$result = @mysqli_query($dbc, $query);

while($row = @mysqli_fetch_array($result)) {
    print "<p>". $row['name'] . " " . $row['surname'] . " (" . $row['country_name'] . ")</p>";
}
?>