<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Unos Članka</title>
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
        <form enctype="multipart/form-data" action="" method="POST">
            <div class="form-item">
                <label for="title">Naslov vijesti</label>
                <div class="form-field">
                    <input type="text" name="title" class="form-field-textual">
                </div>
            </div>
            <div class="form-item">
                <label for="about">Kratki sadržaj vijesti (do 50 znakova)</label>
                <div class="form-field">
                    <textarea name="about" id="" cols="30" rows="10" class="form-field-textual"></textarea>
                </div>
            </div>
            <div class="form-item">
                <label for="content">Sadržaj vijesti</label>
                <div class="form-field">
                    <textarea name="content" id="" cols="30" rows="10" class="form-field-textual"></textarea>
                </div>
            </div>
            <div class="form-item">
                <label for="photo">Slika:</label>
                <div class="form-field">
                    <input type="file" accept="image/jpg" class="input-text" name="photo"/>
                </div>
            </div>
            <div class="form-item">
                <label for="category">Kategorija vijesti</label>
                <div class="form-field">
                    <select name="category" id="" class="form-field-textual">
                        <option value="politika">Politika</option>
                        <option value="kriminal">Kriminal</option>
                        <option value="sport">Sport</option>
                    </select>
                </div>
            </div>
            <div class="form-item">
                <label>Spremiti u arhivu:
                    <div class="form-field">
                        <input type="checkbox" name="archive">
                    </div>
                </label>
            </div>
            <div class="form-item">
                <button type="reset" value="Poništi">Poništi</button>
                <button type="submit" value="Prihvati">Prihvati</button>
            </div>
        </form>
    </body>

    <footer>
        <p><?php echo date('d.m.Y.'); ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">Unos</p>
    </footer>
</html>

<?php
include 'connect.php';
error_reporting(E_ERROR | E_PARSE);

$title=$_POST['title'];
$about=$_POST['about'];
$content=$_POST['content'];
$picture = $_FILES['photo']['name'];
$category=$_POST['category'];
$date=date('d.m.Y.');

if (isset($_POST['archive'])) {
    $archive = 1;
} else {
    $archive=0;
}

$target_dir = 'images/'.$picture;
move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir);

$query = "INSERT INTO articles (date, header, summary, text, image, category, archive) VALUES ('$date', '$title', '$about', '$content', '$picture', '$category', '$archive')";

$result = mysqli_query($dbc, $query) or die('Error querying databese.');
mysqli_close($dbc);
?>