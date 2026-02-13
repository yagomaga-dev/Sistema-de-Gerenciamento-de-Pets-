<?php
class Proprietario {
    private $id;
    private $nome;
    private $telefone;

    public function __construct($id, $nome, $telefone) {
        $this->id = $id;
        $this->nome = $nome;
        $this->telefone = $telefone;
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getTelefone() {
        return $this->telefone;
    }
}
