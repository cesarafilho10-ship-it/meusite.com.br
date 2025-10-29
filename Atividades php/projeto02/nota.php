<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formulário de Notas</title>
</head>
<body>
    <h2>Informe a disciplina e a nota</h2>
    <form action="calcula_nota.php" method="post">
        <label for="disciplina">Disciplina:</label>
        <input type="text" id="disciplina" name="disciplina" required><br><br>

        <label for="nota">Nota:</label>
        <input type="number" id="nota" name="nota" step="0.1" min="0" max="10" required><br><br>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>
