<?php
include 'connect.php';
define('UPLPATH', 'images/');

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Zavrsni</title>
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
                        <li><a href="unos.php">Administracija</a></li>
                    </ul>
                </nav>
            </div>
        </section>
    </head>

    <body>
        <section id="art-section-head">
            <?php
                $query = "SELECT * FROM articles WHERE archive=0 AND id='$id' LIMIT 1";
                $result = mysqli_query($dbc, $query);

                $row = mysqli_fetch_array($result);

                echo '<div id="article-header">';
                    echo '<h2>' . $row['header'] . '</h2>';
                    echo '<p>' . $row['date'] . '</p>';
                echo '</div>';
                echo '<h3>' . $row['summary'] . '</h3>';

                echo '<div id="art-header-img-box">';
                    echo '<img id="art-header-img" src="' . UPLPATH . $row['image'] . '"';
                echo '</div>';
            ?>
        </section>

        <section id="art-section-cont">
            <?php
                echo '<p>' . $row['text'] . '</p>';
            ?>
        </section>
    </body>

    <footer>
        <p><?php echo date('d.m.Y.'); ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">
            <?php echo $row['header']; ?>
        </p>
    </footer>
</html>