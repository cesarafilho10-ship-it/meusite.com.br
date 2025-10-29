<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topicos = simplexml_load_file("topicos.xml");
    $id = intval($_POST['id']);
    $comentario = $topicos->topicos[$id]->comentarios->addChild("comentario");
    $comentario->addChild("nome", $_POST['nome']);
    $comentario->addChild("mensagem", $_POST['nome']);
    $topicos->asXML("topicos.xml");
    header("location: listar.php");
}
?>
