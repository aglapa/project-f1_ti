<?php
function renderScoreForm(bool $canSave, bool $scoreSaved, string $scoreMessage): void {
    if ($canSave && !$scoreSaved): ?>
        <form method="post">
            <input type="text" name="nick" maxlength="20" placeholder="Twój nick" required>
            <button type="submit" name="save_score" value="1" class="przycisk_potwierdz">Zapisz wynik</button>
        </form>
    <?php endif;
    if ($scoreMessage !== ""): ?>
        <p><strong><?= htmlspecialchars($scoreMessage, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif;
}

function renderScoreTable(array $topScores): void { ?>
    <h2>Najlepsze wyniki</h2>
    <table class="highscores-table">
        <tr><th>#</th><th>Nick</th><th>Punkty</th><th>Data</th></tr>
        <?php foreach ($topScores as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row['nick'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) $row['score'] ?></td>
                <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php }