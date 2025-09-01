<?php
session_start();
include_once 'conexao_classe.php';

// Verifica se a conexão foi estabelecida
if (!$link) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

// Verifica se 'id_classe' está definido na sessão
if (!isset($_SESSION['id_classe'])) {
    die("ID da classe não definido na sessão.");
}

$id_classe = $_SESSION['id_classe'];

// Filtra e valida os dados do formulário
$codigo = filter_input(INPUT_POST, "codigo", FILTER_SANITIZE_NUMBER_INT);
$nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$data_de_nascimento = filter_input(INPUT_POST, "data_de_nascimento", FILTER_SANITIZE_NUMBER_INT); // Ajustado para STRING
$telefone = filter_input(INPUT_POST, "telefone", FILTER_SANITIZE_STRING); // Ajustado para STRING
$classe = filter_input(INPUT_POST, "classe", FILTER_SANITIZE_STRING);
$nome_da_classe = filter_input(INPUT_POST, "nome_da_classe", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Verifica se os dados foram filtrados corretamente
if ($codigo === null || $nome === null || $data_de_nascimento === null || $telefone === null || $classe === null || $nome_da_classe === null) {
    die("Dados do formulário inválidos.");
}

// Prepara a consulta SQL usando prepared statements
$sql = "UPDATE class SET codigo = ?, nome = ?, data_de_nascimento = ?, telefone = ?, classe = ?, nome_da_classe = ? WHERE id_classe = ?";
$stmt = $link->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da consulta: " . $link->error);
}

// Associa os parâmetros e executa a consulta
$stmt->bind_param("isssssi", $codigo, $nome, $data_de_nascimento, $telefone, $classe, $nome_da_classe, $id_classe);
$success = $stmt->execute();

// Verifica se a consulta foi executada com sucesso
if ($success) {
    // Verifica o número de linhas afetadas
    if ($stmt->affected_rows > 0) {
        header("Location: consultas_classe.php");
        exit();
    } else {
        echo "Nenhuma alteração foi feita.";
    }
} else {
    echo "Erro ao executar a consulta: " . $stmt->error;
}

// Fecha a declaração e a conexão
$stmt->close();
$link->close();
?>
