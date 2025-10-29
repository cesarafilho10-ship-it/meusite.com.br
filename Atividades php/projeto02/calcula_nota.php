<?php
// Recebendo os dados do formulário
$disciplina = $_POST['disciplina'];
$nota = floatval($_POST['nota']);

echo "<h2>Resultado da Disciplina: $disciplina</h2>";

if ($nota >= 7) {
    echo "<p>Status: <strong>Aprovado</strong></p>";
} elseif ($nota >= 5) {
    echo "<p>Status: <strong>Recuperação</strong></p>";
} else {
    echo "<p>Status: <strong>Reprovado</strong></p>";
}
?>
