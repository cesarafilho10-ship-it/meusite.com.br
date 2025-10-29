<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    echo "Você precisa estar logado para criar um tópico.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topicos = simplexml_load_file("topicos.xml");
    $novo->addChild("autor", $_SESSION['usuario']);
    $novo->addChild("titulo", $_POST['titulo']);
    $novo->addChild("mensagem", $_POST['mensagem']);
    $novo->addChild("autor")
}