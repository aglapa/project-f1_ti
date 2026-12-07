<?php
require_once __DIR__ . '/mode_driver_logic.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style_games.css">
    <link rel="stylesheet" href="/css/themes.css">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <title>Gry o F1 - Kierowcy</title>
    <style>
        .loldle-table {
            width: 100%;
            max-width: 1000px;
            margin: 20px auto;
            border-collapse: separate;
            border-spacing: 6px;
            color: #fff;
        }
        .loldle-table th,
        .loldle-table td {
            padding: 10px 8px;
            text-align: center;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        .loldle-table th {
            background: rgba(0, 0, 0, 0.45);
        }
        .cell-exact {
            background-color: #2e7d32;
        }
        .cell-higher,
        .cell-lower {
            background-color: #c62828;
        }
        .cell-driver-win {
            background-color: #2e7d32;
            font-weight: bold;
        }
        .cell-driver-wrong {
            background-color: rgba(255, 255, 255, 0.12);
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <h1><a id="link_header" href="/index.html">Gry o F1</a></h1>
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
        <h1 style="color: white;">Zgadnij kierowcę</h1>
        <p style="color: white;">
            Próby: <strong><?= $attemptsUsed ?> / <?= $maxAttempts ?></strong>
        </p>

        <?php if ($message !== ""): ?>
            <p style="color: white;"><strong><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php endif; ?>

        <?php if ($driverGameOver !== null): ?>
            <h2 style="color: white;">
                <?= $driverGameOver === 'won' ? 'Gratulacje, odgadnięto!' : 'Koniec gry!' ?>
            </h2>
            <?php if ($targetDriver): ?>
                <p style="color: white;">Szukany kierowca: <strong><?= htmlspecialchars($targetDriver['imie_nazwisko'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php endif; ?>
            <form method="post">
                <button class="przycisk_potwierdz" type="submit" name="restart" value="1">Zagraj jeszcze raz</button>
            </form>
        <?php elseif (count($allDrivers) > 0): ?>
            <form method="post" autocomplete="off">
                <input type="text" name="guess_name" list="drivers-list" placeholder="Wpisz lub wybierz kierowcę..." required autofocus>
                <datalist id="drivers-list">
                    <?php foreach ($allDrivers as $driver): ?>
                        <option value="<?= htmlspecialchars($driver['imie_nazwisko'], ENT_QUOTES, 'UTF-8') ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <button class="przycisk_potwierdz" type="submit">Zgadnij</button>
            </form>
        <?php else: ?>
            <p style="color: white;">Brak kierowców w bazie danych.</p>
        <?php endif; ?>

        <?php if (count($guesses) > 0): ?>
            <table class="loldle-table">
                <thead>
                    <tr>
                        <th>Kierowca</th>
                        <?php foreach ($statColumns as $meta): ?>
                            <th><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guesses as $row): ?>
                        <tr>
                            <td class="<?= $row['is_correct'] ? 'cell-driver-win' : 'cell-driver-wrong' ?>">
                                <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <?php foreach ($statColumns as $col => $meta): ?>
                                <?php $cell = $row['cells'][$col]; ?>
                                <td class="cell-<?= $cell['status'] ?>">
                                    <?= (int) $cell['value'] ?>
                                    <?php if ($cell['arrow'] !== ''): ?>
                                        <span><?= $cell['arrow'] ?></span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <footer>
        <p>Stworzone jako zaliczenie projektu z technologii internetowych przez Kacpra Grabelus, Bartosza Gutmańskiego oraz Adama Glapę. <a id="link_footer" href="/credits.html">Credits/Atrybucje</a></p>
    </footer>
    <script src="js/switcher.js"></script>
</body>
</html>