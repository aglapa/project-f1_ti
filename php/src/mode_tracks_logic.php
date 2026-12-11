<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/highscores_backup.php';

$maxRounds = 5;
$startLives = 3;

$servername = getenv('DB_HOST');
$username   = getenv('DB_USER');
$password   = getenv('DB_PASSWORD');
$dbname     = getenv('DB_NAME');

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
restoreScoresIfEmpty($conn);

function startNewGame(int $startLives): void {
    $_SESSION['score'] = 0;
    $_SESSION['lives'] = $startLives;
    $_SESSION['round'] = 1;
    $_SESSION['used_ids'] = [];
    $_SESSION['game_over'] = null; // null | 'won' | 'lost'
    $_SESSION['score_saved'] = false;
    unset($_SESSION['target_track_id']);
}

function pickNextTrack(mysqli $conn): ?int {
    $used = array_map('intval', $_SESSION['used_ids'] ?? []);

    if (count($used) > 0) {
        $placeholders = implode(',', array_fill(0, count($used), '?'));
        $types = str_repeat('i', count($used));
        $sql = "SELECT id FROM f1_tracks WHERE id NOT IN ($placeholders) ORDER BY RAND() LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$used);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $res = $conn->query("SELECT id FROM f1_tracks ORDER BY RAND() LIMIT 1");
        $row = $res ? $res->fetch_assoc() : null;
    }

    if (!$row) {
        return null;
    }

    $id = (int) $row['id'];
    $_SESSION['used_ids'][] = $id;
    $_SESSION['target_track_id'] = $id;
    return $id;
}

if (!isset($_SESSION['round']) || isset($_POST['restart'])) {
    startNewGame($startLives);
}

$message = "";

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['guess_id'])
    && $_SESSION['game_over'] === null
) {
    $guessId  = (int) $_POST['guess_id'];
    $targetId = (int) ($_SESSION['target_track_id'] ?? 0);

    if ($targetId > 0 && $guessId === $targetId) {
        $_SESSION['score']++;
        $message = "Brawo, dobra odpowiedź!";

        if ($_SESSION['round'] >= $maxRounds) {
            $_SESSION['game_over'] = 'won';
            unset($_SESSION['target_track_id']);
        } else {
            $_SESSION['round']++;
            if (pickNextTrack($conn) === null) {
                $_SESSION['game_over'] = 'won';
            }
        }
    } else {
        $_SESSION['lives']--;
        if ($_SESSION['lives'] <= 0) {
            $_SESSION['lives'] = 0;
            $_SESSION['game_over'] = 'lost';
            unset($_SESSION['target_track_id']);
            $message = "Koniec żyć! Przegrana.";
        } else {
            $message = "Zły tor! Tracisz 1 życie – spróbuj jeszcze raz.";
        }
    }
}

if ($_SESSION['game_over'] === null && !isset($_SESSION['target_track_id'])) {
    if (pickNextTrack($conn) === null) {
        $_SESSION['game_over'] = 'won';
    }
}

$currentTrack = null;
if ($_SESSION['game_over'] === null && isset($_SESSION['target_track_id'])) {
    $stmt = $conn->prepare("SELECT id, nazwa, obraz FROM f1_tracks WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['target_track_id']);
    $stmt->execute();
    $currentTrack = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$allTracks = [];
$listRes = $conn->query("SELECT id, nazwa FROM f1_tracks ORDER BY nazwa ASC");
if ($listRes) {
    while ($r = $listRes->fetch_assoc()) {
        $allTracks[] = $r;
    }
}

$scoreMessage = ""; // do zrozumienia jeszcze, do not merge to develop please

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['save_score'])
    && $_SESSION['game_over'] !== null
    && empty($_SESSION['score_saved'])
) {
    $nick = mb_substr(trim($_POST['nick'] ?? ''), 0, 20);
    if ($nick === '') {
        $scoreMessage = "Podaj nick.";
    } else {
        $s = (int) $_SESSION['score'];
        $stmt = $conn->prepare("INSERT INTO f1_highscores (nick, score, mode) VALUES (?, ?, 'tracks')");
        $stmt->bind_param("si", $nick, $s);
        $stmt->execute();
        $stmt->close();
        backupScore($nick, $s, 'tracks');
        $_SESSION['score_saved'] = true;
        $scoreMessage = "Wynik zapisany!";
    }
}

$topScores = [];
$res = $conn->query("SELECT nick, score, created_at FROM f1_highscores
                     WHERE mode = 'tracks'
                     ORDER BY score DESC, created_at ASC LIMIT 10");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $topScores[] = $r;
    }
}

$conn->close();

$round     = (int) $_SESSION['round'];
$score     = (int) $_SESSION['score'];
$lives     = (int) $_SESSION['lives'];
$gameOver  = $_SESSION['game_over'];