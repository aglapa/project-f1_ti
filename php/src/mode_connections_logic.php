<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/highscores_backup.php';

$maxMistakes = 4;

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

$difficultyLevels = [
    1 => ['label' => 'Łatwy',         'color' => '#eab308', 'text' => '#111827'],
    2 => ['label' => 'Średni',        'color' => '#22c55e', 'text' => '#111827'],
    3 => ['label' => 'Trudny',        'color' => '#3b82f6', 'text' => '#ffffff'],
    4 => ['label' => 'Bardzo trudny', 'color' => '#a855f7', 'text' => '#ffffff'],
];

function startNewConnectionsGame(mysqli $conn, array $difficultyLevels): void {
    $_SESSION['conn_categories']  = [];
    $_SESSION['conn_tiles']       = [];
    $_SESSION['conn_solved_ids']  = [];
    $_SESSION['conn_mistakes']    = 0;
    $_SESSION['conn_game_over']   = null; // null | 'won' | 'lost'
    $_SESSION['connections_score_saved'] = false;

    $res = $conn->query("SELECT id, kategoria, slowo_1, slowo_2, slowo_3, slowo_4 FROM f1_connections ORDER BY RAND() LIMIT 4");
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }

    if (count($rows) < 4) {
        return;
    }

    $categories = [];
    $tiles = [];
    $tileIndex = 1;
    $level = 1;

    foreach ($rows as $row) {
        $catId = (int) $row['id'];
        $words = [
            trim($row['slowo_1']),
            trim($row['slowo_2']),
            trim($row['slowo_3']),
            trim($row['slowo_4']),
        ];

        $categories[$catId] = [
            'id'         => $catId,
            'name'       => $row['kategoria'],
            'level'      => $level,
            'color'      => $difficultyLevels[$level]['color'],
            'text_color' => $difficultyLevels[$level]['text'],
            'words'      => $words,
        ];

        foreach ($words as $word) {
            $tiles[] = [
                'id'          => 't_' . $tileIndex++,
                'word'        => $word,
                'category_id' => $catId,
            ];
        }

        $level++;
    }

    shuffle($tiles);

    $_SESSION['conn_categories'] = $categories;
    $_SESSION['conn_tiles']      = $tiles;
}

function evaluateConnectionsGuess(array $selectedIds): array {
    $categories = $_SESSION['conn_categories'] ?? [];
    $tiles      = $_SESSION['conn_tiles'] ?? [];
    $solvedIds  = $_SESSION['conn_solved_ids'] ?? [];
    $mistakes   = (int) ($_SESSION['conn_mistakes'] ?? 0);
    $maxMistakes = 4;

    if (($_SESSION['conn_game_over'] ?? null) !== null) {
        return [
            'ok'      => false,
            'message' => 'Gra już się zakończyła.',
        ];
    }

    $selectedIds = array_values(array_unique(array_map('strval', $selectedIds)));
    if (count($selectedIds) !== 4) {
        return [
            'ok'      => false,
            'message' => 'Zaznacz dokładnie 4 kafelki.',
        ];
    }

    $tileMap = [];
    foreach ($tiles as $tile) {
        $tileMap[$tile['id']] = $tile;
    }

    foreach ($selectedIds as $id) {
        if (!isset($tileMap[$id])) {
            return [
                'ok'      => false,
                'message' => 'Nieprawidłowy wybór kafelka.',
            ];
        }
        if (in_array($tileMap[$id]['category_id'], $solvedIds, true)) {
            return [
                'ok'      => false,
                'message' => 'Te słowa należą już do odgadniętej kategorii.',
            ];
        }
    }

    // Liczymy, ile słów z wybranych należy do każdej kategorii
    $countsByCat = [];
    foreach ($selectedIds as $id) {
        $catId = (int) $tileMap[$id]['category_id'];
        $countsByCat[$catId] = ($countsByCat[$catId] ?? 0) + 1;
    }

    arsort($countsByCat);
    $topCatId = (int) array_key_first($countsByCat);
    $topCount = (int) reset($countsByCat);

    if ($topCount === 4) {
        $_SESSION['conn_solved_ids'][] = $topCatId;
        $solvedCategory = $categories[$topCatId];

        // Usuwamy odgadnięte kafelki z aktywnej planszy
        $_SESSION['conn_tiles'] = array_values(array_filter(
            $tiles,
            fn($t) => (int) $t['category_id'] !== $topCatId
        ));

        if (count($_SESSION['conn_solved_ids']) === 4) {
            $_SESSION['conn_game_over'] = 'won';
            return [
                'ok'              => true,
                'match'           => true,
                'solved_category' => $solvedCategory,
                'game_over'       => 'won',
                'mistakes'        => $mistakes,
                'message'         => 'Brawo! Wszystkie 4 kategorie odgadnięte!',
            ];
        }

        return [
            'ok'              => true,
            'match'           => true,
            'solved_category' => $solvedCategory,
            'game_over'       => null,
            'mistakes'        => $mistakes,
            'message'         => 'Trafiona kategoria: ' . $solvedCategory['name'] . '!',
        ];
    }

    // Pudło
    $mistakes++;
    $_SESSION['conn_mistakes'] = $mistakes;
    $oneAway = ($topCount === 3);

    if ($mistakes >= $maxMistakes) {
        $_SESSION['conn_game_over'] = 'lost';
        $remainingCategories = [];
        foreach ($categories as $catId => $cat) {
            if (!in_array($catId, $_SESSION['conn_solved_ids'], true)) {
                $remainingCategories[] = $cat;
            }
        }
        $_SESSION['conn_tiles'] = [];

        return [
            'ok'                   => true,
            'match'                => false,
            'one_away'             => $oneAway,
            'game_over'            => 'lost',
            'mistakes'             => $mistakes,
            'remaining_categories' => $remainingCategories,
            'message'              => 'Koniec prób! Oto pozostałe kategorie.',
        ];
    }

    $left = $maxMistakes - $mistakes;
    $msg = $oneAway
        ? "Blisko! Brakuje tylko 1 słowa do kategorii. Pozostało błędów: {$left}."
        : "To nie jest poprawna czwórka. Pozostało błędów: {$left}.";

    return [
        'ok'        => true,
        'match'     => false,
        'one_away'  => $oneAway,
        'game_over' => null,
        'mistakes'  => $mistakes,
        'message'   => $msg,
    ];
}

// Obsługa żądania AJAX (sprawdzanie 4 słów bez przeładowania)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check_guess') {
    header('Content-Type: application/json; charset=utf-8');
    $rawIds = $_POST['tile_ids'] ?? [];
    if (is_string($rawIds)) {
        $decoded = json_decode($rawIds, true);
        $rawIds = is_array($decoded) ? $decoded : [];
    }
    $result = evaluateConnectionsGuess(is_array($rawIds) ? $rawIds : []);
    $conn->close();
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['conn_categories']) || isset($_POST['restart'])) {
    startNewConnectionsGame($conn, $difficultyLevels);
}
$connGameOver = $_SESSION['conn_game_over'] ?? null;
$connScore    = count($_SESSION['conn_solved_ids'] ?? [])
              + ($connGameOver === 'won' ? ($maxMistakes - (int) ($_SESSION['conn_mistakes'] ?? 0)) : 0);
$canSave      = $connGameOver !== null;
$scoreMessage = handleScoreSave($conn, 'connections', $connScore, $canSave);
$scoreSaved   = !empty($_SESSION['connections_score_saved']);
$topScores    = fetchTopScores($conn, 'connections');
$conn->close();

$categories    = $_SESSION['conn_categories'] ?? [];
$activeTiles   = $_SESSION['conn_tiles'] ?? [];
$solvedIds     = $_SESSION['conn_solved_ids'] ?? [];
$mistakesUsed  = (int) ($_SESSION['conn_mistakes'] ?? 0);
$gameOver      = $_SESSION['conn_game_over'] ?? null;

$solvedCategories = [];
foreach ($solvedIds as $id) {
    if (isset($categories[$id])) {
        $solvedCategories[] = $categories[$id];
    }
}

$remainingCategories = [];
if ($gameOver === 'lost') {
    foreach ($categories as $catId => $cat) {
        if (!in_array($catId, $solvedIds, true)) {
            $remainingCategories[] = $cat;
        }
    }
}