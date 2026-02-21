<?php
session_start();
$title = 'Exodus';
$is_logged = isset($_SESSION['account_id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="particles-js"></div>
<header class="site-header">
    <div class="container nav-wrap">
        <div class="nav-left">
            <div class="brand">EXODUS</div>
        </div>
        <nav class="menu">
            <a href="?p=noticias"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="?p=cadastro"><i class="fa-solid fa-user-plus"></i> Cadastro</a>
            <a href="?p=ranking"><i class="fa-solid fa-trophy"></i> Ranking</a>
            <a href="?p=apresentacao"><i class="fa-solid fa-book"></i> Apresentacao</a>
            <a href="?p=moedas"><i class="fa-solid fa-coins"></i> Moedas</a>
        </nav>
    </div>
</header>
<main class="container">
