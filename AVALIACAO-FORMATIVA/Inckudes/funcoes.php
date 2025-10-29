<?php
// includes/funcoes.php

function lerDados($arquivo) {
    if (!file_exists($arquivo)) {
        // cria arquivo vazio com permissão adequada
        @mkdir(dirname($arquivo), 0755, true);
        file_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    $conteudo = file_get_contents($arquivo);
    return json_decode($conteudo, true) ?? [];
}

function salvarDados($arquivo, $dados) {
    // garante diretorio
    if (!is_dir(dirname($arquivo))) {
        @mkdir(dirname($arquivo), 0755, true);
    }
    file_put_contents($arquivo, json_encode(array_values($dados), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function proximoId($dados) {
    if (empty($dados)) return 1;
    $ids = array_column($dados, 'id');
    return max($ids) + 1;
}

function adicionarRegistro($arquivo, $novo) {
    $dados = lerDados($arquivo);
    $novo['id'] = proximoId($dados);
    $dados[] = $novo;
    salvarDados($arquivo, $dados);
    return $novo['id'];
}

function buscarPorId($arquivo, $id) {
    $dados = lerDados($arquivo);
    foreach ($dados as $item) {
        if ((int)$item['id'] === (int)$id) return $item;
    }
    return null;
}

function atualizarRegistro($arquivo, $id, $novosDados) {
    $dados = lerDados($arquivo);
    foreach ($dados as $i => $item) {
        if ((int)$item['id'] === (int)$id) {
            $novosDados['id'] = $item['id'];
            $dados[$i] = array_merge($item, $novosDados);
            salvarDados($arquivo, $dados);
            return true;
        }
    }
    return false;
}

function removerRegistro($arquivo, $id) {
    $dados = lerDados($arquivo);
    $novos = array_filter($dados, function($item) use ($id) {
        return (int)$item['id'] !== (int)$id;
    });
    salvarDados($arquivo, $novos);
    return true;
}
?>
