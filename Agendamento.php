<?php
require_once 'Pet.php';

class Agendamento {
    private $id;
    private $pet;
    private $data;
    private $descricao;

    public function __construct($id, Pet $pet, $data, $descricao) {
        $this->id = $id;
        $this->pet = $pet;
        $this->data = $data;
        $this->descricao = $descricao;
    }

    public function getPet() {
        return $this->pet;
    }

    public function getData() {
        return $this->data;
    }

    public function getDescricao() {
        return $this->descricao;
    }
}
