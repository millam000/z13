<?php
declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/db_config.php';
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Brak autoryzacji']);
    exit();
}

$link = getDbConnection();
$myId = (int) ($_SESSION['idp'] ?? 0);
$isAdmin = ($_SESSION['username'] ?? '') === 'admin';
$action = $_REQUEST['action'] ?? 'list';

if ($action === 'list') {
    // 1. Lista wszystkich pracowników (do combo)
    $empRes = mysqli_query($link, "SELECT idp, nazwisko FROM pracownik ORDER BY nazwisko ASC");
    $employees = mysqli_fetch_all($empRes, MYSQLI_ASSOC);

    // 2. Podzadania, w których zalogowany użytkownik jest wykonawcą
    $stmtSub = mysqli_prepare($link, "
        SELECT pz.idpz, pz.idz, pz.nazwa_podzadania, pz.stan,
               z.nazwa_zadania, pm.nazwisko AS manager_name,
               (SELECT COUNT(*) FROM monit m WHERE m.idpz = pz.idpz) AS monit_count,
               (SELECT m.tresc FROM monit m WHERE m.idpz = pz.idpz ORDER BY m.idm DESC LIMIT 1) AS last_monit
        FROM podzadanie pz
        INNER JOIN zadanie z ON z.idz = pz.idz
        INNER JOIN pracownik pm ON pm.idp = z.idp
        WHERE pz.idp = ?
        ORDER BY z.idz DESC, pz.idpz ASC
    ");
    mysqli_stmt_bind_param($stmtSub, 'i', $myId);
    mysqli_stmt_execute($stmtSub);
    $assigned = mysqli_fetch_all(mysqli_stmt_get_result($stmtSub), MYSQLI_ASSOC);
    mysqli_stmt_close($stmtSub);

    // 3. Zadania, których zalogowany użytkownik jest Project Managerem
    $stmtTasks = mysqli_prepare($link, "
        SELECT z.idz, z.nazwa_zadania, z.idp
        FROM zadanie z
        WHERE z.idp = ?
        ORDER BY z.idz DESC
    ");
    mysqli_stmt_bind_param($stmtTasks, 'i', $myId);
    mysqli_stmt_execute($stmtTasks);
    $managedRaw = mysqli_fetch_all(mysqli_stmt_get_result($stmtTasks), MYSQLI_ASSOC);
    mysqli_stmt_close($stmtTasks);

    $managed = [];
    foreach ($managedRaw as $t) {
        $idz = (int) $t['idz'];
        $stmtPz = mysqli_prepare($link, "
            SELECT pz.idpz, pz.idz, pz.idp, pz.nazwa_podzadania, pz.stan, p.nazwisko AS executor_name
            FROM podzadanie pz
            INNER JOIN pracownik p ON p.idp = pz.idp
            WHERE pz.idz = ?
            ORDER BY pz.idpz ASC
        ");
        mysqli_stmt_bind_param($stmtPz, 'i', $idz);
        mysqli_stmt_execute($stmtPz);
        $subs = mysqli_fetch_all(mysqli_stmt_get_result($stmtPz), MYSQLI_ASSOC);
        mysqli_stmt_close($stmtPz);

        $avg = 0;
        if (count($subs) > 0) {
            $sum = array_sum(array_map(fn($x) => (int) $x['stan'], $subs));
            $avg = (int) round($sum / count($subs));
        }

        $managed[] = [
            'idz'           => $idz,
            'nazwa_zadania' => $t['nazwa_zadania'],
            'progress'      => $avg,
            'subtasks'      => $subs
        ];
    }

    mysqli_close($link);
    echo json_encode([
        'status'    => 'ok',
        'employees' => $employees,
        'assigned'  => $assigned,
        'managed'   => $managed
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

if ($action === 'create_task' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['nazwa_zadania'] ?? ''));
    if ($name === '') {
        echo json_encode(['status' => 'error', 'message' => 'Nazwa zadania jest wymagana']);
        exit();
    }
    $stmt = mysqli_prepare($link, "INSERT INTO zadanie (idp, nazwa_zadania) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, 'is', $myId, $name);
    mysqli_stmt_execute($stmt);
    $newIdz = mysqli_insert_id($link);
    mysqli_stmt_close($stmt);

    // Opcjonalnie od razu pierwsze podzadanie
    $subName = trim((string) ($_POST['nazwa_podzadania'] ?? ''));
    $execId  = (int) ($_POST['executor_idp'] ?? $myId);
    if ($subName !== '' && $execId > 0) {
        $stan = 0;
        $stmtP = mysqli_prepare($link, "INSERT INTO podzadanie (idz, idp, nazwa_podzadania, stan) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmtP, 'iisi', $newIdz, $execId, $subName, $stan);
        mysqli_stmt_execute($stmtP);
        mysqli_stmt_close($stmtP);
    }

    mysqli_close($link);
    echo json_encode(['status' => 'ok', 'idz' => $newIdz]);
    exit();
}

if ($action === 'add_subtask' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idz    = (int) ($_POST['idz'] ?? 0);
    $execId = (int) ($_POST['executor_idp'] ?? 0);
    $name   = trim((string) ($_POST['nazwa_podzadania'] ?? ''));

    // Tylko właściciel zadania lub admin może dodawać podzadania
    $stmtChk = mysqli_prepare($link, "SELECT idp FROM zadanie WHERE idz = ?");
    mysqli_stmt_bind_param($stmtChk, 'i', $idz);
    mysqli_stmt_execute($stmtChk);
    $owner = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    if (!$owner || ((int)$owner['idp'] !== $myId && !$isAdmin)) {
        echo json_encode(['status' => 'error', 'message' => 'Brak uprawnień']);
        exit();
    }
    if ($name === '' || $execId <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Uzupełnij nazwę i wykonawcę']);
        exit();
    }
    $stan = 0;
    $stmt = mysqli_prepare($link, "INSERT INTO podzadanie (idz, idp, nazwa_podzadania, stan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iisi', $idz, $execId, $name, $stan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action === 'update_state' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idpz = (int) ($_POST['idpz'] ?? 0);
    $stan = max(0, min(100, (int) ($_POST['stan'] ?? 0)));

    // Uprawniony tylko Project Manager tego zadania lub admin
    $stmtChk = mysqli_prepare($link, "SELECT z.idp AS pm_id FROM podzadanie pz INNER JOIN zadanie z ON z.idz = pz.idz WHERE pz.idpz = ?");
    mysqli_stmt_bind_param($stmtChk, 'i', $idpz);
    mysqli_stmt_execute($stmtChk);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    if (!$row || ((int)$row['pm_id'] !== $myId && !$isAdmin)) {
        echo json_encode(['status' => 'error', 'message' => 'Brak uprawnień']);
        exit();
    }

    $stmt = mysqli_prepare($link, "UPDATE podzadanie SET stan = ? WHERE idpz = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $stan, $idpz);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action === 'delete_subtask' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idpz = (int) ($_POST['idpz'] ?? 0);
    $stmtChk = mysqli_prepare($link, "SELECT z.idp AS pm_id FROM podzadanie pz INNER JOIN zadanie z ON z.idz = pz.idz WHERE pz.idpz = ?");
    mysqli_stmt_bind_param($stmtChk, 'i', $idpz);
    mysqli_stmt_execute($stmtChk);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    if (!$row || ((int)$row['pm_id'] !== $myId && !$isAdmin)) {
        echo json_encode(['status' => 'error', 'message' => 'Brak uprawnień']);
        exit();
    }

    $stmt = mysqli_prepare($link, "DELETE FROM podzadanie WHERE idpz = ?");
    mysqli_stmt_bind_param($stmt, 'i', $idpz);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action === 'delete_task' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idz = (int) ($_POST['idz'] ?? 0);
    $stmtChk = mysqli_prepare($link, "SELECT idp FROM zadanie WHERE idz = ?");
    mysqli_stmt_bind_param($stmtChk, 'i', $idz);
    mysqli_stmt_execute($stmtChk);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    if (!$row || ((int)$row['idp'] !== $myId && !$isAdmin)) {
        echo json_encode(['status' => 'error', 'message' => 'Brak uprawnień']);
        exit();
    }

    $stmt = mysqli_prepare($link, "DELETE FROM zadanie WHERE idz = ?");
    mysqli_stmt_bind_param($stmt, 'i', $idz);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo json_encode(['status' => 'ok']);
    exit();
}

if ($action === 'send_monit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $idpz = (int) ($_POST['idpz'] ?? 0);
    $tresc = trim((string) ($_POST['tresc'] ?? 'Proszę o aktualizację postępu zadania.'));
    if ($tresc === '') $tresc = 'Proszę o aktualizację postępu zadania.';

    $stmtChk = mysqli_prepare($link, "SELECT pz.idz, pz.idp AS to_idp, z.idp AS pm_id FROM podzadanie pz INNER JOIN zadanie z ON z.idz = pz.idz WHERE pz.idpz = ?");
    mysqli_stmt_bind_param($stmtChk, 'i', $idpz);
    mysqli_stmt_execute($stmtChk);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    if (!$row || ((int)$row['pm_id'] !== $myId && !$isAdmin)) {
        echo json_encode(['status' => 'error', 'message' => 'Brak uprawnień']);
        exit();
    }

    $idz = (int) $row['idz'];
    $toIdp = (int) $row['to_idp'];
    $stmt = mysqli_prepare($link, "INSERT INTO monit (idz, idpz, from_idp, to_idp, tresc) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iiiis', $idz, $idpz, $myId, $toIdp, $tresc);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo json_encode(['status' => 'ok']);
    exit();
}