<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';
require_once __DIR__ . '/db_config.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$link = getDbConnection();
$res = mysqli_query($link, "SELECT * FROM pomiary ORDER BY id DESC LIMIT 1");
$last = mysqli_fetch_assoc($res);
mysqli_close($link);

$points = $last
    ? [['x1', (float)$last['x1']], ['x2', (float)$last['x2']], ['x3', (float)$last['x3']], ['x4', (float)$last['x4']], ['x5', (float)$last['x5']]]
    : [['x1', 0], ['x2', 0], ['x3', 0], ['x4', 0], ['x5', 0]];

$vals = array_column($points, 1);
$minVal = min(0, floor(min($vals) / 10) * 10);
$maxVal = max(10, ceil(max($vals) / 10) * 10);
$span = max(1, $maxVal - $minVal);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie – wykres2.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-4 flex-grow-1" style="max-width: 900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Etap 4 (wykres2.php) – Wykres ostatniego rekordu z bazy</h5>
            </div>
            <div class="card-body text-center">
                <?php if ($last): ?>
                    <p class="text-muted small">Rekord <strong>#<?= (int)$last['id'] ?></strong> z dnia <strong><?= htmlspecialchars($last['datetime']) ?></strong> (<code>SELECT * FROM pomiary ORDER BY id DESC LIMIT 1</code>)[cite: 34].</p>
                <?php endif; ?>
                <svg viewBox="0 0 640 340" class="w-100 border rounded bg-white" style="max-width: 720px;">
                    <text x="320" y="25" text-anchor="middle" font-size="15" font-weight="bold" fill="#1e293b">Wartości x1–x5 z ostatniego pomiaru</text>
                    <?php for ($s = 0; $s <= 5; $s++):
                        $valTick = $minVal + ($span * $s / 5);
                        $y = 285 - ($s * 48); ?>
                        <line x1="60" y1="<?= $y ?>" x2="600" y2="<?= $y ?>" stroke="#e2e8f0" stroke-dasharray="4,4"/>
                        <text x="50" y="<?= $y + 4 ?>" text-anchor="end" font-size="11" fill="#475569"><?= round($valTick, 1) ?></text>
                    <?php endfor; ?>
                    <line x1="60" y1="45" x2="60" y2="285" stroke="#334155" stroke-width="1.5"/>
                    <line x1="60" y1="285" x2="600" y2="285" stroke="#334155" stroke-width="1.5"/>
                    <?php
                    $svgPts = [];
                    foreach ($points as $i => $p) {
                        $x = 90 + $i * 120;
                        $y = 285 - ((($p[1] - $minVal) / $span) * 240);
                        $svgPts[] = "$x,$y";
                    }
                    ?>
                    <polyline fill="none" stroke="#198754" stroke-width="2.5" points="<?= implode(' ', $svgPts) ?>"/>
                    <?php foreach ($points as $i => $p):
                        $x = 90 + $i * 120;
                        $y = 285 - ((($p[1] - $minVal) / $span) * 240); ?>
                        <circle cx="<?= $x ?>" cy="<?= $y ?>" r="5" fill="#198754"/>
                        <text x="<?= $x ?>" y="<?= $y - 10 ?>" text-anchor="middle" font-size="11" font-weight="bold" fill="#198754"><?= $p[1] ?></text>
                        <text x="<?= $x ?>" y="305" text-anchor="middle" font-size="12" font-weight="bold" fill="#334155"><?= $p[0] ?></text>
                    <?php endforeach; ?>
                </svg>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>