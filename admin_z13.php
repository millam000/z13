<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';
require_once __DIR__ . '/db_config.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
if (($_SESSION['username'] ?? '') !== 'admin') {
    header('Location: z13.php');
    exit();
}

$link = getDbConnection();

// 1. Logowania
$logsRes = mysqli_query($link, "
    SELECT l.idl, l.idp, l.login_attempt, l.datetime, l.state, p.nazwisko
    FROM logowanie l
    LEFT JOIN pracownik p ON p.idp = l.idp
    ORDER BY l.idl DESC
    LIMIT 60
");
$logs = mysqli_fetch_all($logsRes, MYSQLI_ASSOC);

// 2. Średni stopień realizacji podzadań dla każdego pracownika + średnia zespołu
$statsRes = mysqli_query($link, "
    SELECT p.idp, p.nazwisko,
           COUNT(pz.idpz) AS sub_count,
           AVG(pz.stan) AS avg_stan
    FROM pracownik p
    LEFT JOIN podzadanie pz ON pz.idp = p.idp
    WHERE p.nazwisko != 'admin'
    GROUP BY p.idp, p.nazwisko
    ORDER BY avg_stan DESC
");
$stats = mysqli_fetch_all($statsRes, MYSQLI_ASSOC);

$teamValues = [];
foreach ($stats as $s) {
    if ((int)$s['sub_count'] > 0) $teamValues[] = (float)$s['avg_stan'];
}
$teamAvg = count($teamValues) > 0 ? array_sum($teamValues) / count($teamValues) : 0;

function speedSymbol(?float $val, float $teamAvg): array {
    if ($val === null) return ['—', 'Brak zadań', 'secondary'];
    if ($val < $teamAvg - 20) return ['🐌', 'Najwolniejszy', 'danger'];
    if ($val < $teamAvg)      return ['🐢', 'Powolny', 'warning'];
    if ($val <= $teamAvg + 15) return ['🚶', 'Przeciętny', 'primary'];
    return ['🐆', 'Najwydajniejszy', 'success'];
}

// 3. Wszystkie zadania w systemie
$allTasksRes = mysqli_query($link, "
    SELECT z.idz, z.nazwa_zadania, pm.nazwisko AS pm_name,
           pz.nazwa_podzadania, pz.stan, ex.nazwisko AS ex_name
    FROM zadanie z
    INNER JOIN pracownik pm ON pm.idp = z.idp
    LEFT JOIN podzadanie pz ON pz.idz = z.idz
    LEFT JOIN pracownik ex ON ex.idp = pz.idp
    ORDER BY z.idz DESC, pz.idpz ASC
");
$allTasks = mysqli_fetch_all($allTasksRes, MYSQLI_ASSOC);

mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Administratora – Zadanie 13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container-fluid py-3 px-4 flex-grow-1" style="max-width: 1400px;">
        <h1 class="h4 fw-bold mb-3"><i class="bi bi-shield-lock text-primary me-2"></i>Panel Administratora (ToDo)</h1>

        <!-- 1. RANKING WYDAJNOŚCI PRACOWNIKÓW -->
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-speedometer2 me-1"></i> Wydajność pracowników vs średnia zespołu</span>
                <span class="badge bg-info text-dark">Średnia zespołu: <?= round($teamAvg, 1) ?>%</span>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Pracownik</th>
                            <th>Liczba podzadań</th>
                            <th>Średnia realizacja</th>
                            <th>Ocena szybkości</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats as $s):
                            $avg = (int)$s['sub_count'] > 0 ? round((float)$s['avg_stan'], 1) : null;
                            [$emoji, $label, $badge] = speedSymbol($avg, $teamAvg); ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($s['nazwisko']) ?></td>
                                <td><?= (int)$s['sub_count'] ?></td>
                                <td><?= $avg !== null ? $avg . '%' : '—' ?></td>
                                <td><span class="badge bg-<?= $badge ?> fs-6"><?= $emoji ?> <?= $label ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-3">
            <!-- 2. WSZYSTKIE ZADANIA -->
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white fw-semibold">
                        <i class="bi bi-list-task me-1"></i> Wszystkie zadania i podzadania
                    </div>
                    <div class="table-responsive" style="max-height: 360px;">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Zadanie (PM)</th>
                                    <th>Podzadanie (Wykonawca)</th>
                                    <th>Stan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($allTasks as $t): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($t['nazwa_zadania']) ?> <small class="text-muted">(<?= htmlspecialchars($t['pm_name']) ?>)</small></td>
                                        <td><?= $t['nazwa_podzadania'] ? htmlspecialchars($t['nazwa_podzadania']) . ' <small class="text-muted">(' . htmlspecialchars($t['ex_name']) . ')</small>' : '<span class="text-muted">—</span>' ?></td>
                                        <td><span class="badge <?= (int)$t['stan'] === 0 ? 'bg-danger' : ((int)$t['stan'] === 100 ? 'bg-success' : 'bg-dark') ?>"><?= (int)$t['stan'] ?>%</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. LOGOWANIA I NIEUDANE PRÓBY -->
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-secondary text-white fw-semibold">
                        <i class="bi bi-clock-history me-1"></i> Logowania i próby brute-force (tabela <code>logowanie</code>)
                    </div>
                    <div class="table-responsive" style="max-height: 360px;">
                        <table class="table table-sm table-striped mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>ID</th>
                                    <th>Data</th>
                                    <th>Użytkownik</th>
                                    <th>Status (state)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $l):
                                    $st = (int)$l['state'];
                                    if ($st === 0) $badge = '<span class="badge bg-success">OK (0)</span>';
                                    elseif ($st === -1) $badge = '<span class="badge bg-dark">Nieznany (-1)</span>';
                                    elseif ($st > 3) $badge = '<span class="badge bg-danger">BLOKADA (' . $st . ')</span>';
                                    else $badge = '<span class="badge bg-warning text-dark">Błąd (' . $st . ')</span>'; ?>
                                    <tr>
                                        <td><?= (int)$l['idl'] ?></td>
                                        <td><?= htmlspecialchars($l['datetime']) ?></td>
                                        <td><?= htmlspecialchars($l['nazwisko'] ?: $l['login_attempt']) ?></td>
                                        <td><?= $badge ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html> 