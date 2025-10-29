<?php
$pastaDestino = "upload/";

if (isset($_FILES["arquivo"]) && $_FILES["arquivo"]["error"] == 0) {
    $nomeArquivo = basename($_FILES["arquivo"]["name"]);
    $caminhoCompleto = $pastaDestino . $nomeArquivo;

    // Verifica se o arquivo é uma imagem
    $tipoArquivo = strtolower(pathinfo($caminhoDestino, PATHINFO_EXTENSION));
    $tiposPermitidos = array("jpg", "jpeg", "png", "gif", "wep");

    if (in_array($tipoArquivo, $tiposPermitidos)) {
        // Move o arquivo para a pasta de destino
        if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $caminhoDestino)) {
            echo "Upload realizado com seucesso! <br>";
            echo "<a href='index.php'>Voltar para a galeria</a>";
        } else {
            echo "Erro ao salvar o arquivo.";
        }
    } else {
        echo "Apenas arquivos de imagem (JPG, JPEG, PNG, GIF) são permitidos.";
    }
} else {
    echo "Nenhum arquivo foi enviado ou ocorreu um erro no envio.";
}