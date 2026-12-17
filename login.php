<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/geo_block.php';
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit();
}
$error = $_GET['error'] ?? '';
$wait  = (int) ($_GET['wait'] ?? 60);
$tries = (int) ($_GET['tries'] ?? 0);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logowanie – Zadanie 13 (ToDo)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="text-center">
    <main class="form-signin w-100 m-auto mt-5" style="max-width:360px;padding:15px;">
        <form method="post" action="weryfikuj.php">
            <i class="bi bi-check2-square text-primary" style="font-size:3rem;"></i>
            <h1 class="h3 mb-3 fw-normal">System ToDo – Logowanie</h1>
            <?php if ($error === 'blocked'): ?>
                <div class="alert alert-warning small">
                    <strong>Konto zablokowane!</strong> Zbyt wiele nieudanych prób (ochrona brute-force). Spróbuj ponownie za <?= $wait ?> s.
                </div>
            <?php elseif ($error === '1'): ?>
                <div class="alert alert-danger small">
                    Błędny login lub hasło<?= $tries > 0 ? " (próba $tries/3)" : "" ?>.
                </div>
            <?php endif; ?>
            <div class="form-floating">
                <input type="text" class="form-control" id="user" name="user" placeholder="Login" required>
                <label for="user">Login</label>
            </div>
            <div class="form-floating mt-2">
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Hasło" required>
                <label for="pass">Hasło</label>
            </div>
            <button class="w-100 btn btn-lg btn-primary mt-3" type="submit">Zaloguj</button>
            <p class="mt-3"><a href="register.php">Zarejestruj nowego pracownika</a></p>
        </form>
    </main>
    <script src="twoj_js.js"></script>
</body>
</html>