<?php
require 'config.php';
require 'Proprietario.php';
require 'Pet.php';
require 'Agendamento.php';

// Buscar proprietários
$stmt = $pdo->query("SELECT * FROM proprietarios");
$proprietariosDb = $stmt->fetchAll(PDO::FETCH_ASSOC);
$proprietarios = [];
foreach ($proprietariosDb as $p) {
    $proprietarios[$p['id']] = new Proprietario($p['id'], $p['nome'], $p['telefone']);
}

// Buscar pets
$stmt = $pdo->query("SELECT * FROM pets");
$petsDb = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pets = [];
foreach ($petsDb as $p) {
    $proprietario = $proprietarios[$p['proprietario_id']];
    $pets[$p['id']] = new Pet($p['id'], $p['nome'], $p['especie'], $proprietario);
}

// Inserir um agendamento de exemplo
$stmt = $pdo->prepare("INSERT INTO agendamentos (pet_id, data, descricao) VALUES (?, ?, ?)");
$stmt->execute([1, '2025-10-05 14:00:00', 'Consulta de rotina']);

// Buscar agendamentos
$stmt = $pdo->query("SELECT * FROM agendamentos");
$agendamentosDb = $stmt->fetchAll(PDO::FETCH_ASSOC);
$agendamentos = [];
foreach ($agendamentosDb as $a) {
    $pet = $pets[$a['pet_id']];
    $agendamentos[] = new Agendamento($a['id'], $pet, $a['data'], $a['descricao']);
}

// Exibir agendamentos
foreach ($agendamentos as $ag) {
    echo "Agendamento: " . $ag->getDescricao() . "<br>";
    echo "Data: " . $ag->getData() . "<br>";
    echo "Pet: " . $ag->getPet()->getNome() . " (" . $ag->getPet()->getEspecie() . ")<br>";
    echo "Proprietário: " . $ag->getPet()->getProprietario()->getNome() . "<br><hr>";
}
