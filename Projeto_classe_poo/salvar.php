<? php
require_once "Usuario.php";
require_once "Professor.php";
require_once "Aluno.php";

// Caminho do arquivo JSON
$banco = 'banco.json';

// Ler dados existentes
$dados = [];
if (file_exists($banco)) {
    $json = file_get_contents($banco);  
    $dados = json_decode($json, true);

}

// Receber dados do formulário
$tipo = $_POST['tipo'] ?? ';
$nome = $_POST['nome'] ?? '';
$email = $ POST['email'] ??