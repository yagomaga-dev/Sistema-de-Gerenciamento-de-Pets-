<?php
require_once 'Proprietario.php';

class Pet {
    private $id;
    private $nome;
    private $especie;
    private $proprietario;

    public function __construct($id, $nome, $especie, Proprietario $proprietario) {
        $this->id = $id;
        $this->nome = $nome;
        $this->especie = $especie;
        $this->proprietario = $proprietario;
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEspecie() {
        return $this->especie;
    }

    public function getProprietario() {
        return $this->proprietario;
    }
}
