<?php
include 'connect.php';
define('UPLPATH', 'images/');
error_reporting(E_ERROR | E_PARSE);
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Naslovna</title>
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
                        <li><a href="admin_login.php">Administracija</a></li>
                    </ul>
                </nav>
            </div>
        </section>
    </head>

    <body>
        <section class="inx-section">
            <h1>Politika</h1>
            <div class="inx-section-artlist">
                <?php
                    $query = "SELECT * FROM articles WHERE archive=0 AND category='politika' LIMIT 3";
                    $result = mysqli_query($dbc, $query);
                    $i=0;

                    while ($row = mysqli_fetch_array($result)) {
                        echo '<article class="inx-section-art">';
                            echo '<div class="inx-section-art-img-box">';
                                echo '<img class="inx-section-art-img" src="' . UPLPATH . $row['image'] . '">';
                            echo '</div>';
                            echo '<h6>' . $row['category'] . '</h6>';
                            echo '<h5>';
                            echo '<a href="clanak.php?id='.$row['id'].'">';
                            echo $row['header'];
                            echo '</a></h5>';
                        echo '</article>';
                    }
                ?>
            </div>
        </section>

        <section class="inx-section">
            <h1>Sport</h1>
            <div class="inx-section-artlist">
                <?php
                    $query = "SELECT * FROM articles WHERE archive=0 AND category='sport' LIMIT 3";
                    $result = mysqli_query($dbc, $query);
                    $i=0;

                    while ($row = mysqli_fetch_array($result)) {
                        echo '<article class="inx-section-art">';
                            echo '<div class="inx-section-art-img-box">';
                                echo '<img class="inx-section-art-img" src="' . UPLPATH . $row['image'] . '">';
                            echo '</div>';
                            echo '<h6>' . $row['category'] . '</h6>';
                            echo '<h5>';
                            echo '<a href="clanak.php?id='.$row['id'].'">';
                            echo $row['header'];
                            echo '</a></h5>';
                        echo '</article>';
                    }
                ?>
            </div>
        </section>
    </body>

    <footer>
        <p><?php echo date('d.m.Y.'); ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">Naslovna</p>
    </footer>
</html>