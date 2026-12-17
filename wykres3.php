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
$res = mysqli_query($link, "SELECT id, x1, x2, x3, x4, x5, datetime FROM pomiary ORDER BY id ASC");
$records = mysqli_fetch_all($res, MYSQLI_ASSOC);
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie – wykres3.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-4 flex-grow-1" style="max-width: 1050px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-bezier me-2"></i>Etap 5 (wykres3.php) – Wykres 5 serii temperatur X1, X2, X3, X4, X5</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Pięć krzywych odpowiadających kolejnym wartościom zmiennych x1–x5 ze wszystkich rekordów w tabeli <code>pomiary</code>[cite: 34].</p>
                <div id="chart5Series" style="width: 100%; height: 420px;"></div>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
    <script>
    const dbRows = <?= json_encode($records, JSON_UNESCAPED_UNICODE) ?>;
    google.charts.load('current', { packages: ['corechart'] });
    google.charts.setOnLoadCallback(function () {
        const rows = [['Rekord', 'x1', 'x2', 'x3', 'x4', 'x5']];
        dbRows.forEach(r => {
            rows.push([
                '#' + r.id + ' (' + r.datetime.substring(11, 16) + ')',
                parseFloat(r.x1),
                parseFloat(r.x2),
                parseFloat(r.x3),
                parseFloat(r.x4),
                parseFloat(r.x5)
            ]);
        });
        const data = google.visualization.arrayToDataTable(rows);
        const chart = new google.visualization.LineChart(document.getElementById('chart5Series'));
        chart.draw(data, {
            title: 'Wykres temperatur X1, X2, X3, X4, X5',
            pointSize: 5,
            legend: { position: 'right' },
            colors: ['#0dcaf0', '#198754', '#fd7e14', '#0d6efd', '#dc3545']
        });
    });
    </script>
</body>
</html>