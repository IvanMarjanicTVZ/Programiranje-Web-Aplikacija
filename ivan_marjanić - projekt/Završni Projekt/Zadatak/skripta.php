<?php
$title = isset($_POST["title"]) ? $_POST["title"] :"";
$about = isset($_POST["about"]) ? $_POST["about"] :"";
$content = isset($_POST["content"]) ? $_POST["content"] :"";
$photo = isset($_POST["photo"]) ? $_POST["photo"] :"";
$category = isset($_POST["category"]) ? $_POST["category"] :"";
$archive = isset($_POST["archive"]) ? $_POST["archive"] :"";
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Članak</title>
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
                        <li><a href="">Politika</a></li>
                        <li><a href="">Kriminal</a></li>
                        <li><a href="">Sport</a></li>
                        <li><a href="unos.php">Administracija</a></li>
                    </ul>
                </nav>
            </div>
        </section>
    </head>

    <body>
        <section id="art-section-head">
            <div id="article-header">
                <h2><?php echo $title; ?></h2>
                <p><?php echo date("j M Y"); ?></p>
            </div>
            <h3><?php echo $about; ?></h3>
            <div id="art-header-img-box">
                <div id="art-header-img">
                    <?php echo "<img src='$photo'>"; ?>
                </div>
            </div>
        </section>

        <section id="art-section-cont">
            <p><?php echo $content; ?></p>
        </section>
    </body>

    <footer>
        <p>Lorem ipsum <?php echo date("j M Y") ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">Article Title</p>
    </footer>
</html>