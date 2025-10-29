<?php
// includes/header.php
// calcula caminho do CSS com base na localização do script atual
$script = str_replace('\\','/', $_SERVER['SCRIPT_NAME']);
if (strpos($script, '/paginas/') !== false) {
    $root = dirname(dirname($script)); // /PIZZARIA
} else {
    $root = dirname($script); // /PIZZARIA
}
$css = ($root === '/' ? '' : $root) . '/style.css';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pizzaria Bella Massa 🍕</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>🍕 Pizzaria Bella Massa</h1>
        <nav class="main-nav">
            <a href="<?= ($root === '' ? '/' : $root) ?>/index.php">Início</a>
            <a href="<?= ($root === '' ? '' : $root) ?>/paginas/clientes.php">Clientes</a>
            <a href="<?= ($root === '' ? '' : $root) ?>/paginas/pedidos.php">Pedidos</a>
            <a href="<?= ($root === '' ? '' : $root) ?>/paginas/sobre.php">Sobre</a>
        </nav>
    </div>
</header>
<main class="container">
