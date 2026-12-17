<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie – formularz.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-4 flex-grow-1" style="max-width: 520px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-input-cursor-text me-2"></i>Etap 2 (formularz.php) – Wprowadź dane X1–X5</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger py-2">Wypełnij poprawnie wszystkie 5 pól (zakres od -50 do 100)[cite: 32].</div>
                <?php endif; ?>
                <form method="POST" action="add_pomiar.php">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="mb-3">
                            <label for="x<?= $i ?>" class="form-label fw-semibold">Wartość x<?= $i ?> (od -50 do 100):</label>
                            <input type="number" step="any" class="form-control" id="x<?= $i ?>" name="x<?= $i ?>" min="-50" max="100" required>
                        </div>
                    <?php endfor; ?>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-send me-1"></i> Send (Zapisz do tabeli pomiary)
                    </button>
                </form>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>