<?php
include 'connect.php';
error_reporting(E_ERROR | E_PARSE);
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Prijava</title>
        <link rel="stylesheet" href="styles.css">

        <section id="header">
            <div id="header-ico-box">
                <img id="header-ico" src="images\key\Symbol.png">
            </div>
            <div id="header-log-nav">
                <div id="header-log-box">
                    <div id="header-log-box-marg">
                        <img id="header-log" src="images\key\word_logo.png">
                    </div>
                </div>
                <nav id="header-nav">
                    <ul>
                        <li><a href="index.php">Naslovna</a></li>
                        <li><a href="kategorija.php?id=politika">Politika</a></li>
                        <li><a href="kategorija.php?id=kriminal">Kriminal</a></li>
                        <li><a href="kategorija.php?id=sport">Sport</a></li>
                        <li><a href="administracija.php">Administracija</a></li>
                    </ul>
                </nav>
            </div>
        </section>
    </head>

    <body>
        <form action="" method="post">
            <label for="username">Korisničko ime:</label>
            <input name="username" type="text">
            <br><br>
            <label for="password">Lozinka:</label>
            <input name="password" type="text">
            <br><br>
            <input value="Prijavi se" type="submit">
            <br><br>
        </form>

        <?php
        $username = isset($_POST['username']) ? $_POST['username'] :'';
        $password = isset($_POST['password']) ? $_POST['password'] :'';

        $query = "SELECT * FROM korisnik WHERE username='$username'";
        $result = mysqli_query($dbc, $query);
        $row = mysqli_fetch_array($result);

        if (password_verify($password, $row['password']) && $row['level'] > 0) {
            header('Location:administracija.php');
        } else if ($row['level'] > 0) {
            echo 'Kriva lozinka';
        } else {
            echo $username . ', nemate dovoljna prava za pristup ovoj stranici.';
            echo '<br><br>';
            echo 'Registrirajte se na http://localhost/webaplikacije/Zavr%C5%A1ni%20Projekt/Zadatak/registracija.php';
        }
        ?>
    </body>

    <footer>
        <p><?php echo date('d.m.Y.'); ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">Prijava</p>
    </footer>
</html>