<?php
function scoresFile(): string {
    return getenv('SCORES_FILE') ?: '/var/www/data/highscores.txt';
}

// Append one score to the txt file (call after every INSERT)
function backupScore(string $nick, int $score, string $mode): void {
    $line = json_encode([
        'nick'       => $nick,
        'score'      => $score,
        'mode'       => $mode,
        'created_at' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE) . "\n";
    file_put_contents(scoresFile(), $line, FILE_APPEND | LOCK_EX);
}

// If the table is empty, reload everything from the txt file
function restoreScoresIfEmpty(mysqli $conn): void {
    $file = scoresFile();
    if (!file_exists($file)) {
        return;
    }
    $res = $conn->query("SELECT COUNT(*) AS c FROM f1_highscores");
    if (!$res || (int) $res->fetch_assoc()['c'] > 0) {
        return;
    }

    $stmt = $conn->prepare(
        "INSERT INTO f1_highscores (nick, score, mode, created_at) VALUES (?, ?, ?, ?)"
    );
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $r = json_decode($line, true);
        if (!$r) continue;
        $stmt->bind_param("siss", $r['nick'], $r['score'], $r['mode'], $r['created_at']);
        $stmt->execute();
    }
    $stmt->close();
}
function handleScoreSave(mysqli $conn, string $mode, int $score, bool $gameOver): string {
    $key = $mode . '_score_saved';

    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST'
        || !isset($_POST['save_score'])
        || !$gameOver
        || !empty($_SESSION[$key])
    ) {
        return "";
    }

    $nick = mb_substr(trim($_POST['nick'] ?? ''), 0, 20);
    if ($nick === '') {
        return "Podaj nick.";
    }

    $stmt = $conn->prepare("INSERT INTO f1_highscores (nick, score, mode) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $nick, $score, $mode);
    $stmt->execute();
    $stmt->close();

    backupScore($nick, $score, $mode);
    $_SESSION[$key] = true;
    return "Wynik zapisany!";
}

function fetchTopScores(mysqli $conn, string $mode, int $limit = 10): array {
    $rows = [];
    $stmt = $conn->prepare(
        "SELECT nick, score, created_at FROM f1_highscores
         WHERE mode = ? ORDER BY score DESC, created_at ASC LIMIT ?"
    );
    $stmt->bind_param("si", $mode, $limit);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $rows[] = $r;
    }
    $stmt->close();
    return $rows;
}