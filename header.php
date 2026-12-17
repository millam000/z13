<?php
declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    exit();
}
$isAdmin = ($_SESSION['username'] ?? '') === 'admin';
?>
<header>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top py-1 shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand ps-2 fw-semibold" href="index.php">
                    <i class="bi bi-check2-square me-1"></i>Portal ToDo
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="main_nav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="z13.php">
                                <i class="bi bi-list-check me-1"></i>Zadanie 13 – Harmonogram ToDo
                            </a>
                        </li>
                        <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold text-warning" href="admin_z13.php">
                                <i class="bi bi-shield-lock me-1"></i>Panel Administratora
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Goście portalu</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="polecenie3_4.php">Wszystkie zdarzenia</a></li>
                                <li><a class="dropdown-item" href="polecenie3_5.php">Unikalne IP + akcje</a></li>
                                <li><a class="dropdown-item" href="polecenie3_6.php">Sortowanie po wejściach</a></li>
                            </ul>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <span class="nav-link text-white">
                                <img src="<?= htmlspecialchars($_SESSION['avatar'] ?? 'media/avatars/default.png') ?>" height="24" width="24" class="rounded-circle object-fit-cover me-1" alt="avatar">
                                <?= htmlspecialchars($_SESSION['username']) ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Wyloguj</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>