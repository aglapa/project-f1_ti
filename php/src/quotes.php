<?php
require_once __DIR__ . '/mode_quotes_logic.php';
require_once __DIR__ . '/score_ui.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style_games.css">
    <link rel="stylesheet" href="/css/themes.css">
    <link rel="stylesheet" href="/css/style_highscores.css">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <title>Gry o F1 - Cytaty</title>
</head>
<body>
    <header>
        <h1><a id="link_header" href="../index.html">Gry o F1</a></h1>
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
        <h1 style="color: white;">Cytaty</h1>
        <p>Runda: <strong><?= $round ?> / <?= $maxRounds ?></strong> | Punkty: <strong><?= $score ?></strong> | Życia: <strong><?= $lives ?></strong></p>

        <?php if ($message !== ""): ?>
            <p><strong><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php endif; ?>

        <?php if ($gameOver !== null): ?>
            <h2>
                <?= $gameOver === 'won' ? 'Ukończono wszystkie rundy!' : 'Koniec gry!' ?>
                <?php renderScoreForm($canSave, $scoreSaved, $scoreMessage); ?>
            </h2>
            <p>Twój wynik: <strong><?= $score ?> / <?= $maxRounds ?></strong></p>
            <form method="post">
                <button type="submit" name="restart" value="1" class="przycisk_potwierdz">Zagraj jeszcze raz</button>
            </form>
        <?php elseif ($currentQuote): ?>
            <blockquote>
                „<?= htmlspecialchars($currentQuote['cytat'], ENT_QUOTES, 'UTF-8') ?>”
            </blockquote>

            <?php if ($showHint && !empty($currentQuote['podpowiedz'])): ?>
                <p>
                    <em>Podpowiedź: <?= htmlspecialchars($currentQuote['podpowiedz'], ENT_QUOTES, 'UTF-8') ?></em>
                </p>
            <?php endif; ?>

            <form method="post">
                <select name="guess_person" required>
                    <option value="">-- Wybierz osobę --</option>
                    <?php foreach ($persons as $person): ?>
                        <option value="<?= htmlspecialchars($person, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($person, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="przycisk_potwierdz">Zgadnij</button>
            </form>
            <hr>
        <div id="score-table">
            <?php else: ?>
                <p>Za mało torów w bazie danych, aby rozegrać rundy.</p>
            <?php endif; ?>
            <?php renderScoreTable($topScores); ?>
        </div>
    </div>
    <footer>
        <p>Stworzone jako zaliczenie projektu z technologii internetowych przez Kacpra Grabelus, Bartosza Gutmańskiego oraz Adama Glapę. <a id="link_footer" href="/pages/credits.html">Credits/Atrybucje</a></p>
    </footer>
    <script src="js/switcher.js"></script>
</body>
</html>