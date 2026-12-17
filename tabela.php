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
$res = mysqli_query($link, "SELECT id, x1, x2, x3, x4, x5, datetime FROM pomiary ORDER BY id DESC");
$rows = mysqli_fetch_all($res, MYSQLI_ASSOC);
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie – tabela.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-4 flex-grow-1" style="max-width: 960px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-table me-2"></i>Etap 3 (tabela.php) – Zawartość tabeli <code>pomiary</code></h5>
                <a href="formularz.php" class="btn btn-light btn-sm fw-semibold">+ Dodaj wpis</a>
            </div>
            <div class="card-body">
                <?php if (isset($_GET['added'])): ?>
                    <div class="alert alert-success py-2">Nowy rekord został dodany do bazy danych.</div>
                <?php endif; ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>id</th>
                                <th>x1</th>
                                <th>x2</th>
                                <th>x3</th>
                                <th>x4</th>
                                <th>x5</th>
                                <th>Data/Godzina</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td class="fw-bold"><?= (int) $r['id'] ?></td>
                                    <td><?= htmlspecialchars((string) $r['x1']) ?></td>
                                    <td><?= htmlspecialchars((string) $r['x2']) ?></td>
                                    <td><?= htmlspecialchars((string) $r['x3']) ?></td>
                                    <td><?= htmlspecialchars((string) $r['x4']) ?></td>
                                    <td><?= htmlspecialchars((string) $r['x5']) ?></td>
                                    <td><?= htmlspecialchars((string) $r['datetime']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>