<?php
$servername = "localhost";
$username = "root";
$password = "";
$basename = "vjezba16";

$dbc = mysqli_connect($servername, $username, $password, $basename) or die('Error connecting to MySQL server.'.mysqli_error());
mysqli_set_charset($dbc, "utf8");

if(isset($_POST['edit'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $country_code = $_POST['country_code'];

    $query = "
        UPDATE users
        SET name='$name',
            surname='$surname',
            country_code='$country_code'
        WHERE id=$id
    ";

    mysqli_query($dbc, $query);
}


$query = "
    SELECT *
    FROM users
    LEFT JOIN country
    ON country.country_code = users.country_code
";

$result = mysqli_query($dbc, $query);


$countries_query = "SELECT * FROM country";
$countries_result = mysqli_query($dbc, $countries_query);

$countries = [];

while($country = mysqli_fetch_assoc($countries_result)) {
    $countries[] = $country;
}
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vjezba 18</title>
        <meta name="description" content="vjezba18">
    </head>
    <body>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

    <form method="POST">

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="name" value="<?php echo $row['name']; ?>">
        <input type="text" name="surname" value="<?php echo $row['surname']; ?>">
        <select name="country_code">

            <?php foreach($countries as $country) { ?>

                <option
                    value="<?php echo $country['country_code']; ?>"

                    <?php
                    if($country['country_code'] == $row['country_code']) {
                        echo "selected";
                    }
                    ?>
                >
                    <?php echo $country['country_name']; ?>
                </option>

            <?php } ?>

        </select>

        <input type="submit" name="edit" value="Save">

    </form>

    <br>

    <?php } ?>

    </body>
</html>