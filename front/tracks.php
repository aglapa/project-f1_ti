<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_games.css">
    <link rel="stylesheet" href="themes.css">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <title>Gry o F1 - Tory</title>
</head>
<body>
    <header>
        <h1><a id="link_header" href="index.html">Gry o F1</a></h1>
    </header>
    <div id="motywy">
        <p>Wybierz swój motyw:
            <select id="theme-select">
                <option value="default">Default F1</option>
                <option value="ferrari">Ferrari</option>
                <option value="mclaren">McLaren</option>
                <option value="mercedes">Mercedes</option>
                <option value="redbull">Red Bull</option>
                <option value="astonmartin">Aston Martin</option>
                <option value="alpine">Alpine</option>
                <option value="williams">Williams</option>
                <option value="vcarb">RB (VCARB)</option>
                <option value="audi">Audi</option>
                <option value="haas">Haas</option>
                <option value="cadillac">Cadillac</option>
            </select>
        </p>
    </div>
    <div id="content-srodkowy">
        <h1 style="color: white;">Connections</h1>
        <?php
            $servername = getenv('DB_HOST');
            $username = getenv('DB_USER');
            $password = getenv('DB_PASSWORD');
            $dbname = getenv('DB_NAME');

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM f1_tracks";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<p>" . $row["nazwa"] . "</p>";
                    echo "<img src='" . $row["obraz"] . "' alt='" . $row["obraz"] . "'>";
                }
            } else {
                echo "0 results";
            }

            $conn->close();
        ?>
    </div>
    <footer>
        <p>Stworzone jako zaliczenie projektu z technologii internetowych przez Kacpra Grabelus, Bartosza Gutmańskiego oraz Adama Glapę. <a id="link_footer" href="credits.html">Credits/Atrybucje</a></p>
    </footer>
    <script src="switcher.js"></script>
</body>
</html>