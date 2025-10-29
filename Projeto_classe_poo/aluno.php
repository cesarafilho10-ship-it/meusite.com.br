<? php
require_once "Usuario.php";

// Classe Filha - Aluno
    class Aluno extends Usuario {
        private $matricula;
    
    _construct($nome, $email, $matricula) {
        parent: :_ construct($nome, $email);
        $this->matricula = $matricula;
    }

    public function getMatricula() {
        return $this->matricula;
    }
    public function exibirInfo() {
        return parent : :exibirInfo() . " | Matrícula: {$this->matricula}";
    }
    public function estudar() {
        return "{$this->nome} está estudando ... ";
    }
    
    }