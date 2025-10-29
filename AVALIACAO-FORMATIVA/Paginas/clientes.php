<?php
// paginas/clientes.php
include_once(__DIR__ . "/../includes/header.php");
include_once(__DIR__ . "/../includes/funcoes.php");

$arquivo = __DIR__ . "/../dados/clientes.json";
$erro = '';

// Exclusão via GET
if (isset($_GET['acao']) && $_GET['acao'] === 'excluir' && isset($_GET['id'])) {
    removerRegistro($arquivo, (int)$_GET['id']);
    header("Location: clientes.php");
    exit;
}

// Inserção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    if ($nome === '' || $telefone === '' || $endereco === '') {
        $erro = "Preencha todos os campos.";
    } else {
        adicionarRegistro($arquivo, [
            'nome' => $nome,
            'telefone' => $telefone,
            'endereco' => $endereco
        ]);
        header("Location: clientes.php");
        exit;
    }
}

$clientes = lerDados($arquivo);
?>

<section class="page">
    <h2>Clientes</h2>

    <?php if ($erro): ?>
        <p class="error"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" class="form-inline">
        <input type="text" name="nome" placeholder="Nome do cliente" required>
        <input type="text" name="telefone" placeholder="Telefone" required>
        <input type="text" name="endereco" placeholder="Endereço" required>
        <button type="submit">Cadastrar</button>
    </form>

    <table class="table-list">
        <thead>
            <tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Endereço</th><th>Ações</th></tr>
        </thead>
        <tbody>
        <?php if (empty($clientes)): ?>
            <tr><td colspan="5" style="text-align:center;">Nenhum cliente cadastrado.</td></tr>
        <?php else: ?>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['id']) ?></td>
                    <td><?= htmlspecialchars($c['nome']) ?></td>
                    <td><?= htmlspecialchars($c['telefone']) ?></td>
                    <td><?= htmlspecialchars($c['endereco']) ?></td>
                    <td class="actions">
                        <a href="?acao=excluir&id=<?= $c['id'] ?>" onclick="return confirm('Excluir cliente?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include_once(__DIR__ . "/../includes/footer.php"); ?>
