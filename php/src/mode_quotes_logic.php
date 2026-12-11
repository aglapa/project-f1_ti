<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/highscores_backup.php';

$maxRounds  = 5;
$startLives = 3;
$tableName  = 'f1_quotes'; // zmień na nazwę swojej tabeli z cytatami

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

function startNewQuotesGame(int $startLives): void {
    $_SESSION['quotes_game'] = [
        'score'          => 0,
        'lives'          => $startLives,
        'round'          => 1,
        'used_ids'       => [],
        'target_id'      => null,
        'game_over'      => null, // null | 'won' | 'lost'
        'show_hint'      => false,
    ];
    $_SESSION['quotes_score_saved'] = false;
}

function pickNextQuote(mysqli $conn, string $tableName): ?int {
    $state = &$_SESSION['quotes_game'];
    $used  = array_map('intval', $state['used_ids'] ?? []);

    if (count($used) > 0) {
        $placeholders = implode(',', array_fill(0, count($used), '?'));
        $types        = str_repeat('i', count($used));
        $sql          = "SELECT id FROM {$tableName} WHERE id NOT IN ($placeholders) ORDER BY RAND() LIMIT 1";
        $stmt         = $conn->prepare($sql);
        $stmt->bind_param($types, ...$used);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $res = $conn->query("SELECT id FROM {$tableName} ORDER BY RAND() LIMIT 1");
        $row = $res ? $res->fetch_assoc() : null;
    }

    if (!$row) {
        return null;
    }

    $id = (int) $row['id'];
    $state['used_ids'][] = $id;
    $state['target_id']  = $id;
    $state['show_hint']  = false;
    return $id;
}

if (!isset($_SESSION['quotes_game']) || isset($_POST['restart'])) {
    startNewQuotesGame($startLives);
}

$state   = &$_SESSION['quotes_game'];
$message = "";

// Obsługa odpowiedzi gracza (wybór osoby z <select>)
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['guess_person'])
    && $state['game_over'] === null
) {
    $guessPerson = trim((string) $_POST['guess_person']);
    $targetId    = (int) ($state['target_id'] ?? 0);

    $stmt = $conn->prepare("SELECT osoba FROM {$tableName} WHERE id = ?");
    $stmt->bind_param("i", $targetId);
    $stmt->execute();
    $targetRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $correctPerson = $targetRow ? (string) $targetRow['osoba'] : "";

    if ($correctPerson !== "" && $guessPerson === $correctPerson) {
        $state['score']++;
        $message = "Brawo, to powiedział " . $correctPerson . "!";

        if ($state['round'] >= $maxRounds) {
            $state['game_over'] = 'won';
            $state['target_id'] = null;
        } else {
            $state['round']++;
            if (pickNextQuote($conn, $tableName) === null) {
                $state['game_over'] = 'won';
            }
        }
    } else {
        $state['lives']--;
        if ($state['lives'] <= 0) {
            $state['lives']     = 0;
            $state['game_over'] = 'lost';
            $state['target_id'] = null;
            $message = "Koniec żyć! Właściwa odpowiedź to: " . $correctPerson . ".";
        } else {
            $state['show_hint'] = true;
            $message = "Nietrafione! Tracisz 1 życie – odblokowano podpowiedź.";
        }
    }
}

// Losowanie cytatu na bieżącą rundę, jeśli jeszcze go nie ma
if ($state['game_over'] === null && empty($state['target_id'])) {
    if (pickNextQuote($conn, $tableName) === null) {
        $state['game_over'] = 'won';
    }
}

// Pobranie aktualnego cytatu
$currentQuote = null;
if ($state['game_over'] === null && !empty($state['target_id'])) {
    $stmt = $conn->prepare("SELECT id, cytat, osoba, podpowiedz FROM {$tableName} WHERE id = ?");
    $stmt->bind_param("i", $state['target_id']);
    $stmt->execute();
    $currentQuote = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Unikalna lista osób do <select> (np. Kimi Raikkonen występuje 2 razy w bazie)
$persons = [];
$personRes = $conn->query("SELECT DISTINCT osoba FROM {$tableName} ORDER BY osoba ASC");
if ($personRes) {
    while ($r = $personRes->fetch_assoc()) {
        $persons[] = $r['osoba'];
    }
}
$canSave      = $state['game_over'] !== null;
$scoreMessage = handleScoreSave($conn, 'quotes', (int) $state['score'], $canSave);
$scoreSaved   = !empty($_SESSION['quotes_score_saved']);
$topScores    = fetchTopScores($conn, 'quotes');
$conn->close();

$round    = (int) $state['round'];
$score    = (int) $state['score'];
$lives    = (int) $state['lives'];
$gameOver = $state['game_over'];
$showHint = (bool) $state['show_hint'];