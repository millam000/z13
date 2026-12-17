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
    <title>Zadanie 13 – Harmonogram ToDo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <style>
        .todo-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 14px;
            box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,.06);
        }
        .status-0 { color: #dc3545; font-weight: 600; }
        .status-mid { color: #212529; font-weight: 600; }
        .status-100 { color: #198754; font-weight: 600; }
    </style>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()" class="has-header d-flex flex-column min-vh-100">
    <div id="myHeader"></div>

    <main class="container-fluid py-3 px-4 flex-grow-1" style="max-width: 1400px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h1 class="h4 fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>Witaj, <?= htmlspecialchars($_SESSION['username']) ?></h1>
                <small class="text-muted">Kolory statusu: <span class="status-0">0% (nie rozpoczęte)</span> • <span class="status-mid">1–99% (w toku)</span> • <span class="status-100">100% (gotowe)</span></small>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#newTaskModal">
                    <i class="bi bi-plus-circle me-1"></i> Nowe zadanie
                </button>
                <button class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#newSubtaskModal">
                    <i class="bi bi-node-plus me-1"></i> Dodaj podzadanie
                </button>
            </div>
        </div>

        <div class="row g-3">
            <!-- LEWA KOLUMNA: TWOJE PODZADANIA (WYKONAWCA - TYLKO PODGLĄD) -->
            <div class="col-lg-5">
                <div class="todo-card p-3 h-100">
                    <h2 class="h6 fw-bold text-primary border-bottom pb-2 mb-3">
                        <i class="bi bi-person-check me-1"></i> Twoje podzadania <small class="text-muted fw-normal">(jako Wykonawca – podgląd)</small>
                    </h2>
                    <div id="assignedList"></div>
                </div>
            </div>

            <!-- PRAWA KOLUMNA: TWOJE ZADANIA (PROJECT MANAGER - EDYCJA SUWAKAMI) -->
            <div class="col-lg-7">
                <div class="todo-card p-3 h-100">
                    <h2 class="h6 fw-bold text-success border-bottom pb-2 mb-3">
                        <i class="bi bi-kanban me-1"></i> Twoje zadania <small class="text-muted fw-normal">(jako Project Manager – edycja suwakami)</small>
                    </h2>
                    <div id="managedList"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL: NOWE ZADANIE -->
    <div class="modal fade" id="newTaskModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="newTaskForm">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Utwórz nowe zadanie</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nazwa zadania (projektu)</label>
                        <input type="text" class="form-control" name="nazwa_zadania" required maxlength="150" placeholder="np. Modernizacja sieci Wi-Fi">
                    </div>
                    <hr>
                    <p class="small text-muted mb-2">Opcjonalnie dodaj od razu pierwsze podzadanie (początkowy stan: 0%):</p>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Nazwa podzadania</label>
                        <input type="text" class="form-control form-control-sm" name="nazwa_podzadania" maxlength="150" placeholder="np. Konfiguracja routera">
                    </div>
                    <div class="mb-1">
                        <label class="form-label small mb-1">Przypisz wykonawcę</label>
                        <select class="form-select form-select-sm employee-select" name="executor_idp"></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Zapisz zadanie</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: NOWE PODZADANIE DO ISTNIEJĄCEGO ZADANIA -->
    <div class="modal fade" id="newSubtaskModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="newSubtaskForm">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-node-plus me-2"></i>Dodaj podzadanie</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Wybierz swoje zadanie</label>
                        <select class="form-select" name="idz" id="taskSelect" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nazwa podzadania</label>
                        <input type="text" class="form-control" name="nazwa_podzadania" required maxlength="150">
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold">Wykonawca</label>
                        <select class="form-select employee-select" name="executor_idp" required></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-success fw-semibold">Dodaj podzadanie</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TOAST POWIADOMIENIE -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="infoToast" class="toast align-items-center text-bg-success border-0 shadow" role="alert">
            <div class="d-flex">
                <div class="toast-body fw-semibold" id="infoToastText">Zapisano</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <?php require_once 'footer.php'; ?>

    <script>
    function statusClass(val) {
        val = Number(val);
        if (val <= 0) return 'status-0';
        if (val >= 100) return 'status-100';
        return 'status-mid';
    }

    function showToast(msg) {
        $('#infoToastText').text(msg);
        bootstrap.Toast.getOrCreateInstance(document.getElementById('infoToast'), { delay: 1600 }).show();
    }

    function loadData() {
        $.getJSON('api_z13.php?action=list&_=' + Date.now(), function (res) {
            if (res.status !== 'ok') return;

            // Wypełnij listy pracowników w modalach
            $('.employee-select').each(function () {
                const prev = $(this).val();
                $(this).empty();
                res.employees.forEach(e => {
                    $(this).append(new Option(e.nazwisko, e.idp));
                });
                if (prev) $(this).val(prev);
            });

            // Wypełnij listę zarządzanych zadań
            const tSel = $('#taskSelect').empty();
            res.managed.forEach(t => tSel.append(new Option(t.nazwa_zadania, t.idz)));

            // 1. Render "Twoje podzadania"
            const aBox = $('#assignedList').empty();
            if (res.assigned.length === 0) {
                aBox.html('<div class="text-muted small py-3 text-center">Nie masz obecnie przypisanych żadnych podzadań.</div>');
            } else {
                res.assigned.forEach(item => {
                    const cls = statusClass(item.stan);
                    const monitBadge = Number(item.monit_count) > 0
                        ? `<div class="mt-1 small alert alert-warning py-1 px-2 mb-0"><i class="bi bi-bell-fill me-1"></i><strong>Monit (${item.monit_count}):</strong> ${$('<div>').text(item.last_monit).html()}</div>`
                        : '';
                    aBox.append(`
                        <div class="border rounded p-2 mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="${cls}">
                                    ${$('<div>').text(item.nazwa_zadania).html()}
                                    <span class="text-muted fw-normal">(${$('<div>').text(item.manager_name).html()})</span>
                                    &rarr; ${$('<div>').text(item.nazwa_podzadania).html()}
                                </span>
                                <span class="badge ${Number(item.stan) === 0 ? 'bg-danger' : (Number(item.stan) === 100 ? 'bg-success' : 'bg-dark')}">${item.stan}%</span>
                            </div>
                            ${monitBadge}
                        </div>
                    `);
                });
            }

            // 2. Render "Twoje zadania"
            const mBox = $('#managedList').empty();
            if (res.managed.length === 0) {
                mBox.html('<div class="text-muted small py-3 text-center">Nie zarządzasz jeszcze żadnym zadaniem. Kliknij „Nowe zadanie”.</div>');
            } else {
                res.managed.forEach(t => {
                    const tCls = statusClass(t.progress);
                    let subsHtml = '';
                    if (t.subtasks.length === 0) {
                        subsHtml = '<div class="small text-muted fst-italic">Brak podzadań – dodaj pierwsze przyciskiem powyżej.</div>';
                    } else {
                        t.subtasks.forEach(s => {
                            const sCls = statusClass(s.stan);
                            subsHtml += `
                                <div class="border-top pt-2 mt-2">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <span class="${sCls} flex-grow-1">
                                            ${$('<div>').text(s.nazwa_podzadania).html()}
                                            <span class="text-muted fw-normal">(${$('<div>').text(s.executor_name).html()})</span>
                                            <strong id="pct_${s.idpz}">${s.stan}%</strong>
                                        </span>
                                        <div class="d-flex align-items-center gap-2" style="min-width: 240px;">
                                            <input type="range" class="form-range sub-slider mb-0" min="0" max="100" value="${s.stan}" data-idpz="${s.idpz}">
                                            <button class="btn btn-outline-warning btn-sm py-0 px-1 btn-monit" data-idpz="${s.idpz}" title="Wyślij monit">
                                                <i class="bi bi-bell"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm py-0 px-1 btn-del-sub" data-idpz="${s.idpz}" title="Usuń podzadanie">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    mBox.append(`
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="h6 mb-0 ${tCls}">
                                    ${$('<div>').text(t.nazwa_zadania).html()} (Ty) — średnia: ${t.progress}%
                                </h3>
                                <button class="btn btn-outline-danger btn-sm py-0 px-2 btn-del-task" data-idz="${t.idz}" title="Usuń całe zadanie">
                                    <i class="bi bi-trash me-1"></i>Usuń
                                </button>
                            </div>
                            ${subsHtml}
                        </div>
                    `);
                });
            }
        });
    }

    // Nowe zadanie
    $('#newTaskForm').on('submit', function (e) {
        e.preventDefault();
        $.post('api_z13.php?action=create_task', $(this).serialize(), function (res) {
            if (res.status === 'ok') {
                bootstrap.Modal.getInstance(document.getElementById('newTaskModal')).hide();
                $('#newTaskForm')[0].reset();
                loadData();
                showToast('Utworzono nowe zadanie');
            }
        }, 'json');
    });

    // Nowe podzadanie
    $('#newSubtaskForm').on('submit', function (e) {
        e.preventDefault();
        $.post('api_z13.php?action=add_subtask', $(this).serialize(), function (res) {
            if (res.status === 'ok') {
                bootstrap.Modal.getInstance(document.getElementById('newSubtaskModal')).hide();
                $('#newSubtaskForm')[0].reset();
                loadData();
                showToast('Dodano podzadanie');
            }
        }, 'json');
    });

    // Suwak – podgląd na żywo i automatyczny zapis po puszczeniu
    $(document).on('input', '.sub-slider', function () {
        $('#pct_' + $(this).data('idpz')).text($(this).val() + '%');
    });
    $(document).on('change', '.sub-slider', function () {
        const idpz = $(this).data('idpz');
        const stan = $(this).val();
        $.post('api_z13.php?action=update_state', { idpz, stan }, function (res) {
            if (res.status === 'ok') {
                loadData();
                showToast('Zaktualizowano postęp: ' + stan + '%');
            }
        }, 'json');
    });

    // Monit
    $(document).on('click', '.btn-monit', function () {
        const idpz = $(this).data('idpz');
        const tresc = prompt('Treść monitu dla wykonawcy:', 'Proszę o przyspieszenie realizacji podzadania.');
        if (tresc === null) return;
        $.post('api_z13.php?action=send_monit', { idpz, tresc }, function (res) {
            if (res.status === 'ok') showToast('Wysłano monit do wykonawcy');
        }, 'json');
    });

    // Usuwanie podzadania
    $(document).on('click', '.btn-del-sub', function () {
        if (!confirm('Usunąć to podzadanie?')) return;
        $.post('api_z13.php?action=delete_subtask', { idpz: $(this).data('idpz') }, function (res) {
            if (res.status === 'ok') { loadData(); showToast('Usunięto podzadanie'); }
        }, 'json');
    });

    // Usuwanie całego zadania
    $(document).on('click', '.btn-del-task', function () {
        if (!confirm('Usunąć całe zadanie wraz ze wszystkimi podzadaniami?')) return;
        $.post('api_z13.php?action=delete_task', { idz: $(this).data('idz') }, function (res) {
            if (res.status === 'ok') { loadData(); showToast('Usunięto zadanie'); }
        }, 'json');
    });

    $(document).ready(loadData);
    </script>
</body>
</html>