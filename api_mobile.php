<?php
declare(strict_types=1);
require_once __DIR__ . '/db_config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Wymagana metoda POST']);
    exit();
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    $data = $_POST;
}

$user = trim((string) ($data['user'] ?? ''));
$pass = (string) ($data['pass'] ?? '');

if ($user === '' || $pass === '') {
    echo json_encode(['status' => 'error', 'message' => 'Podaj login i hasło.']);
    exit();
}

$link = getDbConnection();

// 1. Sprawdzenie użytkownika
$stmt = mysqli_prepare($link, "SELECT idp, nazwisko, haslo FROM pracownik WHERE nazwisko = ?");
mysqli_stmt_bind_param($stmt, 's', $user);
mysqli_stmt_execute($stmt);
$rekord = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$rekord) {
    $idpZero = 0;
    $stateMinus = -1;
    $stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmtL, 'isi', $idpZero, $user, $stateMinus);
    mysqli_stmt_execute($stmtL);
    mysqli_stmt_close($stmtL);
    mysqli_close($link);
    echo json_encode(['status' => 'error', 'message' => 'Błędny login lub hasło.']);
    exit();
}

$idp = (int) $rekord['idp'];

// 2. Sprawdzenie blokady brute-force
$stmtChk = mysqli_prepare($link, "SELECT state, TIMESTAMPDIFF(SECOND, datetime, NOW()) AS sec_ago FROM logowanie WHERE idp = ? ORDER BY idl DESC LIMIT 1");
mysqli_stmt_bind_param($stmtChk, 'i', $idp);
mysqli_stmt_execute($stmtChk);
$lastLog = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
mysqli_stmt_close($stmtChk);

$lastState = $lastLog ? (int) $lastLog['state'] : 0;
$secAgo = $lastLog ? (int) $lastLog['sec_ago'] : 9999;

if ($lastState > 3 && $secAgo < 60) {
    $wait = 60 - $secAgo;
    mysqli_close($link);
    echo json_encode(['status' => 'error', 'message' => "Konto zablokowane (brute-force). Spróbuj za {$wait} s."]);
    exit();
}

// 3. Weryfikacja hasła
if ($rekord['haslo'] !== $pass) {
    $newState = ($secAgo >= 60 && $lastState > 3) ? 1 : ($lastState + 1);
    $stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmtL, 'isi', $idp, $user, $newState);
    mysqli_stmt_execute($stmtL);
    mysqli_stmt_close($stmtL);
    mysqli_close($link);

    $msg = $newState > 3
        ? 'Konto zablokowane na 60 s (zbyt wiele nieudanych prób).'
        : "Błędny login lub hasło (próba {$newState}/3).";
    echo json_encode(['status' => 'error', 'message' => $msg]);
    exit();
}

// 4. Udane logowanie -> zapis state = 0
$stateOk = 0;
$stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmtL, 'isi', $idp, $user, $stateOk);
mysqli_stmt_execute($stmtL);
mysqli_stmt_close($stmtL);

if ($rekord['nazwisko'] === 'admin') {
    $sql = "
        SELECT pz.idpz, z.nazwa_zadania, pm.nazwisko AS manager_name,
               ex.nazwisko AS executor_name, pz.nazwa_podzadania, pz.stan,
               'Admin' AS rola
        FROM podzadanie pz
        INNER JOIN zadanie z ON z.idz = pz.idz
        INNER JOIN pracownik pm ON pm.idp = z.idp
        INNER JOIN pracownik ex ON ex.idp = pz.idp
        WHERE pz.stan < 100
        ORDER BY z.idz DESC, pz.idpz ASC
    ";
    $resSub = mysqli_query($link, $sql);
    $tasks = $resSub ? mysqli_fetch_all($resSub, MYSQLI_ASSOC) : [];
} else {
    $stmtSub = mysqli_prepare($link, "
        SELECT pz.idpz, z.nazwa_zadania, pm.nazwisko AS manager_name,
               ex.nazwisko AS executor_name, pz.nazwa_podzadania, pz.stan,
               CASE
                   WHEN pz.idp = ? AND z.idp = ? THEN 'PM + Wykonawca'
                   WHEN z.idp = ? THEN 'Project Manager'
                   ELSE 'Wykonawca'
               END AS rola
        FROM podzadanie pz
        INNER JOIN zadanie z ON z.idz = pz.idz
        INNER JOIN pracownik pm ON pm.idp = z.idp
        INNER JOIN pracownik ex ON ex.idp = pz.idp
        WHERE (pz.idp = ? OR z.idp = ?) AND pz.stan < 100
        ORDER BY z.idz DESC, pz.idpz ASC
    ");
    mysqli_stmt_bind_param($stmtSub, 'iiiii', $idp, $idp, $idp, $idp, $idp);
    mysqli_stmt_execute($stmtSub);
    $resSub = mysqli_stmt_get_result($stmtSub);
    $tasks = $resSub ? mysqli_fetch_all($resSub, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmtSub);
}
mysqli_close($link);

echo json_encode([
    'status' => 'ok',
    'user'   => $rekord['nazwisko'],
    'count'  => count($tasks),
    'tasks'  => $tasks
], JSON_UNESCAPED_UNICODE);