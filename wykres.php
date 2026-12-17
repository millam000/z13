<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$data = [
    ['14:30', 5],
    ['14:35', 2],
    ['14:40', 7],
    ['14:45', 3],
    ['14:50', 1],
];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie – wykres.php</title>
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
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Etap 1 (wykres.php) – Przykład wykresu liniowego</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted small">Wykres wygenerowany na podstawie statycznej tablicy wartości (14:30 – 14:50)[cite: 30].</p>
                <svg viewBox="0 0 640 340" class="w-100 border rounded bg-white" style="max-width: 720px;">
                    <text x="320" y="25" text-anchor="middle" font-size="15" font-weight="bold" fill="#1e293b">Przykład wykresu liniowego</text>
                    <!-- Siatka pozioma -->
                    <?php for ($v = 0; $v <= 8; $v++):
                        $y = 285 - ($v * 30); ?>
                        <line x1="60" y1="<?= $y ?>" x2="600" y2="<?= $y ?>" stroke="#e2e8f0" stroke-dasharray="4,4"/>
                        <text x="50" y="<?= $y + 4 ?>" text-anchor="end" font-size="11" fill="#475569"><?= $v ?></text>
                    <?php endfor; ?>
                    <line x1="60" y1="45" x2="60" y2="285" stroke="#334155" stroke-width="1.5"/>
                    <line x1="60" y1="285" x2="600" y2="285" stroke="#334155" stroke-width="1.5"/>
                    <?php
                    $pts = [];
                    foreach ($data as $i => $row) {
                        $x = 90 + $i * 120;
                        $y = 285 - ($row[1] * 30);
                        $pts[] = "$x,$y";
                    }
                    ?>
                    <polyline fill="none" stroke="#0d6efd" stroke-width="2.5" points="<?= implode(' ', $pts) ?>"/>
                    <?php foreach ($data as $i => $row):
                        $x = 90 + $i * 120;
                        $y = 285 - ($row[1] * 30); ?>
                        <circle cx="<?= $x ?>" cy="<?= $y ?>" r="4.5" fill="#0d6efd"/>
                        <text x="<?= $x ?>" y="<?= $y - 10 ?>" text-anchor="middle" font-size="11" font-weight="bold" fill="#0d6efd"><?= $row[1] ?></text>
                        <text x="<?= $x ?>" y="305" text-anchor="middle" font-size="11" fill="#334155"><?= htmlspecialchars($row[0]) ?></text>
                    <?php endforeach; ?>
                </svg>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>