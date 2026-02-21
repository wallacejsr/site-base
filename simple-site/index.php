<?php
$page = isset($_GET['p']) ? $_GET['p'] : 'noticias';
$allowed = array('noticias', 'download', 'cadastro', 'ranking', 'painel', 'apresentacao', 'moedas', 'logout');
if (!in_array($page, $allowed, true)) {
    $page = 'noticias';
}

if ($page === 'logout') {
    session_start();
    session_destroy();
    header('Location: ?p=noticias');
    exit;
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/' . $page . '.php';
include __DIR__ . '/includes/footer.php';
