<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/highscores_backup.php';

$maxAttempts = 6;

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

$statColumns = [
    'gp_udzial'                       => ['label' => 'GP', 'type' => 'more'],
    'punkty_kariera'                  => ['label' => 'Punkty', 'type' => 'more'],
    'zwyciestwa'                      => ['label' => 'Zwycięstwa', 'type' => 'more'],
    'najwyzsze_miejsce'               => ['label' => 'Najw. miejsce', 'type' => 'position'],
    'podia'                           => ['label' => 'Podia', 'type' => 'more'],
    'pole_positions'                  => ['label' => 'Pole pos.', 'type' => 'more'],
    'najwyzsze_miejsce_kwalifikacje'  => ['label' => 'Najw. kwal.', 'type' => 'position'],
    'mistrzostwa'                     => ['label' => 'Mistrzostwa', 'type' => 'more'],
    'dnf'                             => ['label' => 'DNF', 'type' => 'more'],
];

function startNewDriverGame(mysqli $conn): void {
    $_SESSION['driver_guesses'] = [];
    $_SESSION['driver_game_over'] = null; // null | 'won' | 'lost'
    $_SESSION['driver_score_saved'] = false;
    unset($_SESSION['target_driver_id']);

    $res = $conn->query("SELECT id FROM f1_drivers ORDER BY RAND() LIMIT 1");
    $row = $res ? $res->fetch_assoc() : null;
    if ($row) {
        $_SESSION['target_driver_id'] = (int) $row['id'];
    }
}

function compareDriverGuess(array $guess, array $target, array $statColumns): array {
    $cells = [];

    foreach ($statColumns as $col => $meta) {
        $gVal = (int) $guess[$col];
        $tVal = (int) $target[$col];

        if ($gVal === $tVal) {
            $status = 'exact';
            $arrow  = '';
        } elseif ($meta['type'] === 'more') {
            if ($tVal > $gVal) {
                $status = 'higher';
                $arrow  = '↑';
            } else {
                $status = 'lower';
                $arrow  = '↓';
            }
        } else {
            // Dla pozycji (1 = P1): mniejsza wartość oznacza lepszą pozycję (wyżej w klasyfikacji)
            if ($tVal < $gVal) {
                $status = 'higher';
                $arrow  = '↑';
            } else {
                $status = 'lower';
                $arrow  = '↓';
            }
        }

        $cells[$col] = [
            'value'  => $gVal,
            'status' => $status,
            'arrow'  => $arrow,
        ];
    }

    return [
        'id'         => (int) $guess['id'],
        'name'       => $guess['imie_nazwisko'],
        'is_correct' => ((int) $guess['id'] === (int) $target['id']),
        'cells'      => $cells,
    ];
}

if (!isset($_SESSION['target_driver_id']) || isset($_POST['restart'])) {
    startNewDriverGame($conn);
}

$message = "";
$targetDriver = null;

if (isset($_SESSION['target_driver_id'])) {
    $stmt = $conn->prepare("SELECT * FROM f1_drivers WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['target_driver_id']);
    $stmt->execute();
    $targetDriver = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && (isset($_POST['guess_name']) || isset($_POST['guess_id']))
    && $_SESSION['driver_game_over'] === null
    && $targetDriver
) {
    $guessDriver = null;

    if (!empty($_POST['guess_name'])) {
        $typedName = trim($_POST['guess_name']);

        $stmt = $conn->prepare("SELECT * FROM f1_drivers WHERE LOWER(imie_nazwisko) = LOWER(?) LIMIT 1");
        $stmt->bind_param("s", $typedName);
        $stmt->execute();
        $guessDriver = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$guessDriver && mb_strlen($typedName) >= 2) {
            $like = '%' . $typedName . '%';
            $stmt = $conn->prepare("SELECT * FROM f1_drivers WHERE imie_nazwisko LIKE ? LIMIT 1");
            $stmt->bind_param("s", $like);
            $stmt->execute();
            $guessDriver = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }
    } elseif (!empty($_POST['guess_id'])) {
        $guessId = (int) $_POST['guess_id'];
        $stmt = $conn->prepare("SELECT * FROM f1_drivers WHERE id = ?");
        $stmt->bind_param("i", $guessId);
        $stmt->execute();
        $guessDriver = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if (!$guessDriver) {
        $message = "Nie znaleziono takiego kierowcy. Wybierz go z listy podpowiedzi.";
    } else {
        $guessId = (int) $guessDriver['id'];

        $alreadyGuessed = false;
        foreach ($_SESSION['driver_guesses'] as $prev) {
            if ((int) $prev['id'] === $guessId) {
                $alreadyGuessed = true;
                break;
            }
        }

        if ($alreadyGuessed) {
            $message = "Ten kierowca był już typowany w tej grze!";
        } else {
            $rowResult = compareDriverGuess($guessDriver, $targetDriver, $statColumns);
            array_unshift($_SESSION['driver_guesses'], $rowResult);

            if ($rowResult['is_correct']) {
                $_SESSION['driver_game_over'] = 'won';
            } elseif (count($_SESSION['driver_guesses']) >= $maxAttempts) {
                $_SESSION['driver_game_over'] = 'lost';
            } else {
                $left = $maxAttempts - count($_SESSION['driver_guesses']);
                $message = "Nie ten kierowca. Pozostało prób: " . $left . ".";
            }
        }
    }
}

$allDrivers = [];
$listRes = $conn->query("SELECT id, imie_nazwisko FROM f1_drivers ORDER BY imie_nazwisko ASC");
if ($listRes) {
    while ($r = $listRes->fetch_assoc()) {
        $allDrivers[] = $r;
    }
}
$driverScore  = $maxAttempts - count($_SESSION['driver_guesses'] ?? []) + 1;
$canSave      = ($_SESSION['driver_game_over'] ?? null) === 'won';
$scoreMessage = handleScoreSave($conn, 'driver', $driverScore, $canSave);
$scoreSaved   = !empty($_SESSION['driver_score_saved']);
$topScores    = fetchTopScores($conn, 'driver');
$conn->close();

$guesses        = $_SESSION['driver_guesses'] ?? [];
$attemptsUsed   = count($guesses);
$driverGameOver = $_SESSION['driver_game_over'] ?? null;