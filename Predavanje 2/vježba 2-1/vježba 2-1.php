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
            <h1>PHP dokument</h1>
            <p>Ovu stranicu je izradio Ivan Marjanić.</p>
            <p>PHP je serverski jezik koji generira HTML ili JSON odgovor prema klijentu</p>
            <p><a class="btn" href="https://dark-forge.com/" target="blank">Saznaj više o PHP-u</a></p>
            <footer>&copy; 2025 - Demo za PHP</footer>
        </div>
    </body>

</html>