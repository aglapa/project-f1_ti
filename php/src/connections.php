<?php
require_once __DIR__ . '/mode_connections_logic.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style_games.css">
    <link rel="stylesheet" href="/css/themes.css">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <title>Gry o F1 - Connections</title>
    <style>
        .conn-wrapper {
            width: 100%;
            max-width: 720px;
            margin: 16px auto 32px;
            padding: 0 12px;
            box-sizing: border-box;
            color: #fff;
        }
        .conn-status-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .conn-lives {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }
        .conn-life-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.85);
            display: inline-block;
        }
        .conn-life-dot.used {
            background: rgba(255, 255, 255, 0.2);
        }
        .conn-message {
            min-height: 24px;
            font-weight: bold;
            margin: 10px 0 16px;
            text-align: center;
        }
        .conn-solved-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 10px;
        }
        .conn-solved-banner {
            border-radius: 8px;
            padding: 14px 16px;
            text-align: center;
        }
        .conn-solved-title {
            font-weight: 800;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .conn-solved-words {
            font-size: 0.92rem;
        }
        .conn-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        .conn-tile {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border: 2px solid transparent;
            border-radius: 8px;
            min-height: 76px;
            padding: 8px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.12s ease, background 0.12s ease, border-color 0.12s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            word-break: break-word;
        }
        .conn-tile:hover:not(:disabled) {
            background: rgba(255, 255, 255, 0.24);
        }
        .conn-tile.selected {
            background: rgba(255, 255, 255, 0.92);
            color: #111827;
            border-color: #111827;
            transform: translateY(-2px);
        }
        .conn-controls {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }
        @media (max-width: 560px) {
            .conn-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .conn-tile {
                min-height: 62px;
                font-size: 0.85rem;
            }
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
        <div class="conn-wrapper">
            <h1>F1 Connections</h1>
            <p>Połącz 16 haseł w 4 ukryte kategorie po 4 elementy.</p>

            <?php if (count($categories) < 4): ?>
                <p><strong>Za mało kategorii w bazie danych (potrzeba minimum 4 w tabeli <code>f1_connections</code>).</strong></p>
            <?php else: ?>
                <div class="conn-status-bar">
                    <span>Błędy: <strong id="mistakes-count"><?= $mistakesUsed ?></strong> / <strong><?= $maxMistakes ?></strong></span>
                    <span class="conn-lives" id="lives-dots" aria-label="Pozostałe próby">
                        <?php for ($i = 0; $i < $maxMistakes; $i++): ?>
                            <span class="conn-life-dot <?= $i < $mistakesUsed ? 'used' : '' ?>"></span>
                        <?php endfor; ?>
                    </span>
                </div>

                <p class="conn-message" id="game-message">
                    <?php if ($gameOver === 'won'): ?>
                        Brawo! Wszystkie 4 kategorie odgadnięte!
                    <?php elseif ($gameOver === 'lost'): ?>
                        Koniec prób! Oto pozostałe kategorie.
                    <?php else: ?>
                        Wybierz 4 pasujące do siebie hasła.
                    <?php endif; ?>
                </p>

                <div class="conn-solved-list" id="solved-list">
                    <?php foreach ($solvedCategories as $cat): ?>
                        <div class="conn-solved-banner" style="background-color: <?= htmlspecialchars($cat['color'], ENT_QUOTES, 'UTF-8') ?>; color: <?= htmlspecialchars($cat['text_color'], ENT_QUOTES, 'UTF-8') ?>;">
                            <div class="conn-solved-title"><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="conn-solved-words"><?= htmlspecialchars(implode(', ', $cat['words']), ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endforeach; ?>

                    <?php foreach ($remainingCategories as $cat): ?>
                        <div class="conn-solved-banner" style="background-color: <?= htmlspecialchars($cat['color'], ENT_QUOTES, 'UTF-8') ?>; color: <?= htmlspecialchars($cat['text_color'], ENT_QUOTES, 'UTF-8') ?>; opacity: 0.9;">
                            <div class="conn-solved-title"><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="conn-solved-words"><?= htmlspecialchars(implode(', ', $cat['words']), ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($gameOver === null): ?>
                    <div class="conn-grid" id="tiles-grid">
                        <?php foreach ($activeTiles as $tile): ?>
                            <button
                                type="button"
                                class="conn-tile"
                                data-tile-id="<?= htmlspecialchars($tile['id'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <?= htmlspecialchars($tile['word'], ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="conn-controls">
                    <?php if ($gameOver === null): ?>
                        <button type="button" class="przycisk_potwierdz" id="shuffle-btn">Pomieszaj</button>
                        <button type="button" class="przycisk_potwierdz" id="clear-btn">Odznacz</button>
                        <button type="button" class="przycisk_potwierdz" id="submit-btn" disabled>Sprawdź (0/4)</button>
                    <?php else: ?>
                        <form method="post">
                            <button class="przycisk_potwierdz" type="submit" name="restart" value="1">Zagraj jeszcze raz</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>Stworzone jako zaliczenie projektu z technologii internetowych przez Kacpra Grabelus, Bartosza Gutmańskiego oraz Adama Glapę. <a id="link_footer" href="/credits.html">Credits/Atrybucje</a></p>
    </footer>
    <script src="js/switcher.js"></script>

    <?php if (count($categories) >= 4 && $gameOver === null): ?>
    <script>
    (() => {
        const maxMistakes = <?= (int) $maxMistakes ?>;
        const grid = document.getElementById('tiles-grid');
        const solvedList = document.getElementById('solved-list');
        const messageEl = document.getElementById('game-message');
        const mistakesEl = document.getElementById('mistakes-count');
        const dotsEl = document.getElementById('lives-dots');
        const submitBtn = document.getElementById('submit-btn');
        const clearBtn = document.getElementById('clear-btn');
        const shuffleBtn = document.getElementById('shuffle-btn');
        const controlsEl = document.querySelector('.conn-controls');

        let selectedIds = [];
        let busy = false;

        function updateUI() {
            const buttons = grid ? Array.from(grid.querySelectorAll('.conn-tile')) : [];
            buttons.forEach(btn => {
                btn.classList.toggle('selected', selectedIds.includes(btn.dataset.tileId));
            });
            if (submitBtn) {
                submitBtn.textContent = `Sprawdź (${selectedIds.length}/4)`;
                submitBtn.disabled = busy || selectedIds.length !== 4;
            }
            if (clearBtn) {
                clearBtn.disabled = busy || selectedIds.length === 0;
            }
            if (shuffleBtn) {
                shuffleBtn.disabled = busy;
            }
        }

        function updateLives(mistakes) {
            if (mistakesEl) mistakesEl.textContent = mistakes;
            if (dotsEl) {
                const dots = dotsEl.querySelectorAll('.conn-life-dot');
                dots.forEach((dot, idx) => {
                    dot.classList.toggle('used', idx < mistakes);
                });
            }
        }

        function appendCategoryBanner(cat, dim = false) {
            const div = document.createElement('div');
            div.className = 'conn-solved-banner';
            div.style.backgroundColor = cat.color;
            div.style.color = cat.text_color;
            if (dim) div.style.opacity = '0.9';

            const title = document.createElement('div');
            title.className = 'conn-solved-title';
            title.textContent = cat.name;

            const words = document.createElement('div');
            words.className = 'conn-solved-words';
            words.textContent = cat.words.join(', ');

            div.appendChild(title);
            div.appendChild(words);
            solvedList.appendChild(div);
        }

        function showRestartButton() {
            if (grid) grid.remove();
            if (controlsEl) {
                controlsEl.innerHTML = `
                    <form method="post">
                        <button class="przycisk_potwierdz" type="submit" name="restart" value="1">Zagraj jeszcze raz</button>
                    </form>
                `;
            }
        }

        if (grid) {
            grid.addEventListener('click', (e) => {
                if (busy) return;
                const btn = e.target.closest('.conn-tile');
                if (!btn) return;
                const id = btn.dataset.tileId;

                if (selectedIds.includes(id)) {
                    selectedIds = selectedIds.filter(x => x !== id);
                } else {
                    if (selectedIds.length >= 4) return;
                    selectedIds.push(id);
                }
                updateUI();
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (busy) return;
                selectedIds = [];
                updateUI();
            });
        }

        if (shuffleBtn) {
            shuffleBtn.addEventListener('click', () => {
                if (busy || !grid) return;
                const tiles = Array.from(grid.children);
                for (let i = tiles.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    grid.appendChild(tiles[j]);
                }
            });
        }

        if (submitBtn) {
            submitBtn.addEventListener('click', async () => {
                if (busy || selectedIds.length !== 4) return;
                busy = true;
                updateUI();

                try {
                    const formData = new FormData();
                    formData.append('action', 'check_guess');
                    formData.append('tile_ids', JSON.stringify(selectedIds));

                    const res = await fetch(window.location.href, {
                        method: 'POST',
                        body: formData
                    });
                    const data = await res.json();

                    if (!data.ok) {
                        messageEl.textContent = data.message || 'Błąd sprawdzania.';
                        busy = false;
                        updateUI();
                        return;
                    }

                    messageEl.textContent = data.message;
                    updateLives(data.mistakes);

                    if (data.match) {
                        selectedIds.forEach(id => {
                            const el = grid.querySelector(`[data-tile-id="${CSS.escape(id)}"]`);
                            if (el) el.remove();
                        });
                        selectedIds = [];
                        appendCategoryBanner(data.solved_category, false);

                        if (data.game_over === 'won') {
                            showRestartButton();
                            return;
                        }
                    } else if (data.game_over === 'lost') {
                        (data.remaining_categories || []).forEach(cat => appendCategoryBanner(cat, true));
                        showRestartButton();
                        return;
                    }
                } catch (err) {
                    messageEl.textContent = 'Wystąpił błąd połączenia z serwerem.';
                }

                busy = false;
                updateUI();
            });
        }

        updateUI();
    })();
    </script>
    <?php endif; ?>
</body>
</html>