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
        <title>Administracija</title>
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
        <h1>Dodavanje Članaka</h1>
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
        <?php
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
        ?>

        <h1>Uređivanje Članaka</h1>
        <?php
        $query = "SELECT * FROM articles";
        $result = mysqli_query($dbc, $query);

        while ($row = mysqli_fetch_array($result)) {
            echo '<form enctype="multipart/form-data" action="" method="POST">
                    <div class="form-item">
                    <label for="title">Naslov vjesti:</label>
                    <div class="form-field">
                    <input type="text" name="title" class="form-field-textual"
                    value="'.$row['header'].'">
                    </div>
                    </div>
                    <div class="form-item">
                    <label for="about">Kratki sadržaj vijesti (do 50
                    znakova):</label>
                    <div class="form-field">
                    <textarea name="about" id="" cols="30" rows="10" class="form-
                    field-textual">'.$row['summary'].'</textarea>
                    </div>
                    </div>
                    <div class="form-item">
                    <label for="content">Sadržaj vijesti:</label>
                    <div class="form-field">
                    <textarea name="content" id="" cols="30" rows="10" class="form-
                    field-textual">'.$row['text'].'</textarea>
                    </div>
                    </div>
                    <div class="form-item">
                    <label for="photo">Slika:</label>
                    <div class="form-field">
                    14
                    <input type="file" class="input-text" id="photo"
                    value="'.$row['image'].'" name="photo"/> <br><img src="' . UPLPATH .
                    $row['image'] . '" width=100px>
                    </div>
                    </div>
                    <div class="form-item">
                    <label for="category">Kategorija vijesti:</label>
                    <div class="form-field">
                    <select name="category" id="" class="form-field-textual"
                    value="'.$row['category'].'">
                    <option value="politika">Politika</option>
                    <option value="kriminal">Kriminal</option>
                    <option value="sport">Sport</option>
                    </select>
                    </div>
                    </div>
                    <div class="form-item">
                    <label>Spremiti u arhivu:
                    <div class="form-field">';

            if ($row['archive'] == 0) {
                echo '<input type="checkbox" name="archive" id="archive"/> Arhiviraj?';
            } else {
            echo '<input type="checkbox" name="archive" id="archive" checked/> Arhiviraj?';
            }

            echo '</div>
                </label>
                </div>
                </div>
                <div class="form-item">
                <input type="hidden" name="id" class="form-field-textual"
                value="'.$row['id'].'">
                <button type="reset" value="Poništi">Poništi</button>
                <button type="submit" name="update" value="Prihvati">
                Izmjeni</button>
                <button type="submit" name="delete" value="Izbriši">
                Izbriši</button>
                </div>
                <br><br>
                </form>';

            if (isset($_POST['delete'])) {
                $id=$_POST['id'];
                $query = "DELETE FROM articles WHERE id=$id ";
                $result = mysqli_query($dbc, $query);
            }

            if(isset($_POST['update'])){
                $picture = $_FILES['photo']['name'];
                $title=$_POST['title'];
                $about=$_POST['about'];
                $content=$_POST['content'];
                $category=$_POST['category'];
                if(isset($_POST['archive'])){
                $archive=1;
                }else{
                $archive=0;
                }
                $target_dir = 'images/'.$picture;
                move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir);
                $id=$_POST['id'];
                $query = "UPDATE articles SET header='$title', summary='$about', text='$content',
                image='$picture', category='$category', archive='$archive' WHERE id=$id ";
                $result = mysqli_query($dbc, $query);
            }
        }
        ?>
    </body>

    <footer>
        <p><?php echo date('d.m.Y.'); ?></p>
        <p class="footer-txt">&copy; dark-forge.com</p>
        <p class="footer-txt">
            administracija
        </p>
    </footer>
</html>