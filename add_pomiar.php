<?php declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/db_config.php';

session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formularz.php');
    exit();
}

$vals = [];
for ($i = 1; $i <= 5; $i++) {
    $raw = $_POST["x$i"] ?? '';
    if ($raw === '' || !is_numeric($raw)) {
        header('Location: formularz.php?error=1');
        exit();
    }
    $num = (float) $raw;
    if ($num < -50 || $num > 100) {
        header('Location: formularz.php?error=1');
        exit();
    }
    $vals[$i] = $num;
}

$link = getDbConnection();
$stmt = mysqli_prepare($link, "INSERT INTO pomiary (x1, x2, x3, x4, x5) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'ddddd', $vals[1], $vals[2], $vals[3], $vals[4], $vals[5]);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($link);

header('Location: tabela.php?added=1');
exit();