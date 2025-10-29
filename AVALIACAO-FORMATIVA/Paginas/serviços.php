<?php
// paginas/pedidos.php
include_once(__DIR__ . "/../includes/header.php");
include_once(__DIR__ . "/../includes/funcoes.php");

$arquivo = __DIR__ . "/../dados/pedidos.json";
$arquivoClientes = __DIR__ . "/../dados/clientes.json";

// Exclusão
if (isset($_GET['acao']) && $_GET['acao'] === 'excluir' && isset($_GET['id'])) {
    removerRegistro($arquivo, (int)$_GET['id']);
    header("Location: pedidos.php");
    exit;
}

// Inserção
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = trim($_POST['cliente'] ?? '');
    $sabor = trim($_POST['sabor'] ?? '');
    $tamanho = trim($_POST['tamanho'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    if ($cliente === '' || $sabor === '' || $tamanho === '' || $valor <= 0) {
        $erro = "Preencha todos os campos corretamente.";
    } else {
        adicionarRegistro($arquivo, [
            'cliente' => $cliente,
            'sabor' => $sabor,
            'tamanho' => $tamanho,
            'valor' => $valor
        ]);
        header("Location: pedidos.php");
        exit;
    }
}

$pedidos = lerDados($arquivo);
$clientes = lerDados($arquivoClientes);
?>

<section class="page">
    <h2>Pedidos</h2>

    <form method="POST" class="form-inline">
        <!-- Sugestão: lista de clientes cadastrados (se houver) -->
        <select name="cliente" required>
            <option value="">Selecionar Cliente</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= htmlspecialchars($c['nome']) ?>"><?= htmlspecialchars($c['nome']) ?> — <?= htmlspecialchars($c['telefone']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="sabor" placeholder="Sabor da pizza" required>
        <select name="tamanho" required>
            <option value="">Tamanho</option>
            <option value="Pequena">Pequena</option>
            <option value="Média">Média</option>
            <option value="Grande">Grande</option>
        </select>
        <input type="number" name="valor" placeholder="Valor (R$)" step="0.01" required>
        <button type="submit">Registrar Pedido</button>
    </form>

    <table class="table-list">
        <thead>
            <tr><th>ID</th><th>Cliente</th><th>Sabor</th><th>Tamanho</th><th>Valor (R$)</th><th>Ações</th></tr>
        </thead>
        <tbody>
        <?php if (empty($pedidos)): ?>
            <tr><td colspan="6" style="text-align:center;">Nenhum pedido registrado.</td></tr>
        <?php else: ?>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['cliente']) ?></td>
                    <td><?= htmlspecialchars($p['sabor']) ?></td>
                    <td><?= htmlspecialchars($p['tamanho']) ?></td>
                    <td><?= number_format($p['valor'], 2, ',', '.') ?></td>
                    <td class="actions">
                        <a href="?acao=excluir&id=<?= $p['id'] ?>" onclick="return confirm('Excluir pedido?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include_once(__DIR__ . "/../includes/footer.php"); ?>
