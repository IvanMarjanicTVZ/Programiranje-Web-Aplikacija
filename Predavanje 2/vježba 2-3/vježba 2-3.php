<?php
    $naslov = "PHP dokument - vježba 2-3";
    $autor = "Ivan Marjanić";
    $opis = "PHP je serverski jezik koji generira HTML ili JSON odgovor prema klijentu";
    $linkInfo = "https://dark-forge.com/";
    $linkNatrag = "vježba 2-1.php";

    $tema = "tamna";
    $slika = "php.jpg";
?>

<!DOCTYPE html>
<html lang="hr">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vježba 2-1</title>
        <style>
            :root { 
                --bg: #0f1231; 
                --card: white; 
                --text: black; 
                --muted: #666768; 
                --accent: #2949da; 
            }

            body {
                font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
                font-size: 16px;
                line-height: 1.6;
                margin: 0;
                background: var(--bg);
                color: var(--text);
            }

            * {
                box-sizing: border-box;
            }

            h1 {
                font-size: 2rem;
                margin-top: 0;
                margin-bottom: 16px;
            }

            p {
                margin-bottom: 12px;
                line-height: 1.6;
            }

            footer {
                font-size: 0.9rem;
                color: var(--muted);
            }


            .container {
                max-width: 720px;
                margin: 48px auto;
                background: var(--card);
                padding: 32px;
                border-radius: 16px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
                width: 100%;
                max-width: 720px;
                border-radius: 0.5vw;
                box-shadow: 10px 10px 5px black;
            }

            #links {
                display: flex;
                flex-direction: row;
                gap: 1vw;
            }

            /*button*/
            .btn {
                display: inline-block;
                padding: 10px 16px;
                border: 1px solid var(--accent);
                border-radius: 10px;
                text-decoration: none;
            }

            .btn :hover {
                background: var(--accent);
                color: #ffffff;
            }

            .btn :focus-visible {
                outline: 3px solid var(--accent);
            }

            .btn :active {
                opacity: 80%;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h1><?php echo $naslov; ?></h1>
            <p>Ovu stranicu je izradio <?php echo htmlspecialchars($autor); ?>.</p>
            <div class="image-box">
                <img src="<?php echo $slika; ?>">
            </div>
            <p><?php echo htmlspecialchars($opis); ?></p>
            <form>
                <fieldset>
                    <legend>Odaberi temu</legend>
                    <label>
                        <imput type="radio" name="tema" value="tamna" checked>
                        Tamna
                    </label>
                    <label>
                        <imput type="radio" name="tema" value="svijetla">
                        Svijetla
                    </label>
                </fieldset>
                <fieldset>
                    <legend>Odaberi sliku</legend>
                    <label for="slika">Slika:</label>
                    <select id="slika" name="slika">
                        <option value="php">PHP</option>
                        <option value="server">Server</option>
                        <option value="kod">Kod</option>
                    </select>
                </fieldset>
                <label>
                    <input type="checkbox" name="opis" checked>
                    Prikaži opis
                </label>
                <div id="links">
                    <button class="btn" type="submit">Primijeni odabir</button>
                    <a class="btn" href="<?php echo $linkNatrag; ?>" target="blank">Natrag na vježbu 2-1</a>
                </div>
            </form>
            <footer>&copy; <?php echo date('Y'); ?> - Demo za PHP</footer>
        </div>
    </body>

</html>

<!--vježba 2-3-->