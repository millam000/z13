<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
$isAdmin = ($_SESSION['username'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Miłosz Lamański – Zadanie 13 (ToDo)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <style>
        .service-card { transition: transform .18s ease, box-shadow .18s ease; border: none; border-radius: 16px; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 1rem 2rem rgba(0,0,0,.18) !important; }
        .service-card .icon-wrap { width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; border-radius: 14px; background: rgba(255,255,255,.2); }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-5 flex-grow-1" style="max-width: 1000px;">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Zadanie 13 – System ToDo</h1>
            <p class="text-muted mb-0">Witaj, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Wybierz moduł:</p>
        </div>

        <div class="row g-4">
            <div class="col-md-<?= $isAdmin ? '6' : '8' ?>">
                <a href="z13.php" class="text-decoration-none">
                    <div class="card service-card bg-primary text-white shadow h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="icon-wrap flex-shrink-0">
                                <i class="bi bi-check2-square fs-1"></i>
                            </div>
                            <div>
                                <h2 class="h4 fw-bold mb-1">Harmonogram Zadań ToDo</h2>
                                <p class="small mb-0 opacity-90">
                                    Przeglądaj przypisane podzadania, zarządzaj własnymi projektami, zmieniaj postęp suwakami 0–100% i wysyłaj monity.
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <?php if ($isAdmin): ?>
            <div class="col-md-6">
                <a href="admin_z13.php" class="text-decoration-none">
                    <div class="card service-card bg-dark text-white shadow h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <div class="icon-wrap flex-shrink-0">
                                <i class="bi bi-shield-lock fs-1"></i>
                            </div>
                            <div>
                                <h2 class="h4 fw-bold mb-1">Panel Administratora</h2>
                                <p class="small mb-0 opacity-90">
                                    Logowania i blokady brute-force, podgląd wszystkich zadań oraz ranking wydajności zespołu (ślimak / żółw / człowiek / puma).
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>