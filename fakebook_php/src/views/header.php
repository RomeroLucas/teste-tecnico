<?php
    $has_user = $_SESSION['user_id'] ?? false;
?>
<link rel="stylesheet" href="_css/header.css">
<header>
    <h1>Fakebook</h1>
    <nav>
        <?= $has_user ? '<a href="index.php?p=dashboard">Dashboard</a>' : '<a href="index.php?p=login">Login</a>' ?>
        <?= $has_user ? '<a href="index.php?p=perfil&id=' . $_SESSION['user_id'] . '">Perfil</a>' : '<a href="index.php?p=register">Cadastrar</a>' ?>
        <?= $has_user ? '<a href="index.php?p=logout">Sair</a>' : '' ?>
    </nav>
</header>