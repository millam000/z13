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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_msg'])) {
    $msg = mb_substr(trim((string) $_POST['test_msg']), 0, 40);
    if ($msg === '') {
        $msg = 'Hello, Arduino!';
    }
    $stmt = mysqli_prepare($link, "INSERT INTO hello_arduino (message) VALUES (?)");
    mysqli_stmt_bind_param($stmt, 's', $msg);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: hello_arduino.php?ok=1');
    exit();
}

$res = mysqli_query($link, "SELECT num, message, recorded FROM hello_arduino ORDER BY num DESC LIMIT 50");
$rows = mysqli_fetch_all($res, MYSQLI_ASSOC);
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zadanie pośrednie 12B – hello_arduino</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>
    <main class="container py-4 flex-grow-1" style="max-width: 850px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-cpu me-2"></i>Checkpoint 1 (Zadanie 12B) – Tabela <code>hello_arduino</code></h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-2 mb-3">
                    <div class="col-sm-8">
                        <input type="text" name="test_msg" class="form-control form-control-sm" maxlength="40" value="Hello, Arduino!" placeholder="Wiadomość testowa (max 40 znaków)">
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i> Wstaw rekord testowy
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>num</th>
                                <th>message</th>
                                <th>recorded</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rows)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">Brak wpisów w tabeli <code>hello_arduino</code>[cite: 43].</td></tr>
                            <?php else: ?>
                                <?php foreach ($rows as $r): ?>
                                    <tr>
                                        <td class="fw-bold"><?= (int) $r['num'] ?></td>
                                        <td><?= htmlspecialchars((string) $r['message']) ?></td>
                                        <td><?= htmlspecialchars((string) $r['recorded']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <?php require_once 'footer.php'; ?>
</body>
</html>