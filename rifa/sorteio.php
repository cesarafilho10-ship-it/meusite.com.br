<?php
// Configura timezone
 date_default_timezone_set('America/Sao_Paulo');

// Gera número aleatório
 $numero = rand(0, 1000);

// Pega data e hora
 $data = date('d/m/Y');
 $hora = date('H:i:s');

// Pega IP do usuário
 $ip = $_SERVER['REMOTE_ADDR'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sorteio Simples</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Sorteio de número (0 a 1000)</h1>
    <h2>Número sorteado: <?php echo $numero; ?></h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Data</th>
            <td><?php echo $data; ?></td>
        </tr>
        <tr>
            <th>Hora</th>
            <td><?php echo $hora; ?></td>
        </tr>
        <tr>
            <th>IP do Usuário</th>
            <td><?php echo $ip; ?></td>
        </tr>
    </table>
    <br>
    <form method="get">
        <button type="submit">Sortear novamente</button>
    </form>
</body>
</html>
