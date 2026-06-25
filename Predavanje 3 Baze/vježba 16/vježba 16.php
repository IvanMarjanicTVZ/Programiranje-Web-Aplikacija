<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 16</title>
        <style>
            * {
                font-family: Arial, Helvetica, sans-serif;
            }
            form {
                display: flex;
                flex-direction: column;
                width: 400px;
                gap: 7px;
            }

            form label {
                font-weight: 600;
            }

            form input {
                height: 30px;
                border-color: #13131331;
                border-radius: 5px;
            }

            #submit {
                background-color: #31c549;
                color: white;
            }

            form select {
                height: 30px;
            }
        </style>
    </head>

    <body>
        <h1>Registration Form</h1>
        <form action="" method="post">
            <label for="fname">First Name *</label>
            <input name="fname" type="text">
            <label for="lname">Last Name *</label>
            <input name="lname" type="text">
            <label for="email">Your E-mail *</label>
            <input name="email" type="text">
            <label for="uname">Username *</label>
            <input name="uname" type="text">
            <label for="pass">Password *</label>
            <input name="pass" type="password">
            <labael for="country">Country</labael>
            <select name="country">
                <option value="RC">Republic of Croatia</option>
                <option value="RS">Republic of Slovenia</option>
                <option value="BH">Bosnia and Herzegovina</option>
            </select>
            <input id="submit" type="submit" value="Submit">
        </form>
    </body>
</html>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$basename = "vjezba16";

$dbc = mysqli_connect($servername, $username, $password, $basename) or die('Error connecting to MySQL server.'.mysqli_error());
mysqli_set_charset($dbc, "utf8");

$name = $_POST['fname'];
$surname = $_POST['lname'];
$email = $_POST['email'];
$username = $_POST['uname'];
$password = $_POST['pass'];
$country = $_POST['country'];

$query = "INSERT INTO users (name, surname, email, username, password, country_code) VALUES ('$name', '$surname', '$email', '$username', '$password', '$country')";

$result = mysqli_query($dbc, $query) or die('Error querying databese.');
mysqli_close($dbc);
?>