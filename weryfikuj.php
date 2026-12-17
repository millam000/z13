<?php
declare(strict_types=1);
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/db_config.php';
session_start();

$user = trim((string) ($_POST['user'] ?? ''));
$pass = (string) ($_POST['pass'] ?? '');

$link = getDbConnection();

// Wyszukanie pracownika
$stmt = mysqli_prepare($link, "SELECT * FROM pracownik WHERE nazwisko = ?");
mysqli_stmt_bind_param($stmt, 's', $user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rekord = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Dane do goscieportalu
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$info = @get_browser($ua, true);
$browser = (is_array($info) && !empty($info['browser'])) ? (string) $info['browser'] : 'Nieznana';
$empty = '';
$zero = 0;

if ($rekord) {
    $idp = (int) $rekord['idp'];

    // Sprawdzenie blokady brute-force (ostatni wpis dla tego idp)
    $stmtChk = mysqli_prepare($link, "SELECT state, TIMESTAMPDIFF(SECOND, datetime, NOW()) AS sec_ago FROM logowanie WHERE idp = ? ORDER BY idl DESC LIMIT 1");
    mysqli_stmt_bind_param($stmtChk, 'i', $idp);
    mysqli_stmt_execute($stmtChk);
    $lastLog = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk));
    mysqli_stmt_close($stmtChk);

    $lastState = $lastLog ? (int) $lastLog['state'] : 0;
    $secAgo = $lastLog ? (int) $lastLog['sec_ago'] : 9999;

    if ($lastState > 3 && $secAgo < 60) {
        $wait = 60 - $secAgo;
        mysqli_close($link);
        header("Location: login.php?error=blocked&wait=" . $wait);
        exit();
    }

    if ($rekord['haslo'] === $pass) {
        // Udane logowanie: state = 0
        $state = 0;
        $stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmtL, 'isi', $idp, $user, $state);
        mysqli_stmt_execute($stmtL);
        mysqli_stmt_close($stmtL);

        $action = 'login_ok';
        $stmtG = mysqli_prepare($link, "INSERT INTO goscieportalu (ipaddress, browser, screen_res, window_res, screen_colors, cookies_enabled, java_enabled, language, action, username_attempt) VALUES (?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmtG, 'sssssiisss', $ip, $browser, $empty, $empty, $empty, $zero, $zero, $empty, $action, $user);
        mysqli_stmt_execute($stmtG);
        mysqli_stmt_close($stmtG);

        $_SESSION['logged_in'] = true;
        $_SESSION['username']  = $rekord['nazwisko'];
        $_SESSION['avatar']    = $rekord['nazwa_pliku_fotki_pracownika'] ?: 'media/avatars/default.png';
        $_SESSION['idp']       = $idp;
        $_SESSION['is_admin']  = ($rekord['nazwisko'] === 'admin');

        mysqli_close($link);
        header("Location: index.php");
        exit();
    } else {
        // Nieudane logowanie istniejącego użytkownika: zwiększamy licznik
        $newState = ($secAgo >= 60 && $lastState > 3) ? 1 : ($lastState + 1);
        $stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmtL, 'isi', $idp, $user, $newState);
        mysqli_stmt_execute($stmtL);
        mysqli_stmt_close($stmtL);

        $action = 'login_fail';
        $stmtG = mysqli_prepare($link, "INSERT INTO goscieportalu (ipaddress, browser, screen_res, window_res, screen_colors, cookies_enabled, java_enabled, language, action, username_attempt) VALUES (?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmtG, 'sssssiisss', $ip, $browser, $empty, $empty, $empty, $zero, $zero, $empty, $action, $user);
        mysqli_stmt_execute($stmtG);
        mysqli_stmt_close($stmtG);

        mysqli_close($link);
        if ($newState > 3) {
            header("Location: login.php?error=blocked&wait=60");
        } else {
            header("Location: login.php?error=1&tries=" . $newState);
        }
        exit();
    }
} else {
    // Nieistniejący użytkownik: idp = 0, state = -1
    $idpZero = 0;
    $stateMinus = -1;
    $stmtL = mysqli_prepare($link, "INSERT INTO logowanie (idp, login_attempt, state) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmtL, 'isi', $idpZero, $user, $stateMinus);
    mysqli_stmt_execute($stmtL);
    mysqli_stmt_close($stmtL);

    $action = 'login_fail';
    $stmtG = mysqli_prepare($link, "INSERT INTO goscieportalu (ipaddress, browser, screen_res, window_res, screen_colors, cookies_enabled, java_enabled, language, action, username_attempt) VALUES (?,?,?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmtG, 'sssssiisss', $ip, $browser, $empty, $empty, $empty, $zero, $zero, $empty, $action, $user);
    mysqli_stmt_execute($stmtG);
    mysqli_stmt_close($stmtG);

    mysqli_close($link);
    header("Location: login.php?error=1");
    exit();
}