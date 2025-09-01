<?php
session_start();

// Habilitar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once("conexao_classe.php");

// Obtendo e filtrando os dados do formulário
$codigo = filter_input(INPUT_POST, "codigo", FILTER_SANITIZE_NUMBER_INT);
$nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$data_de_nascimento = filter_input(INPUT_POST, "data_de_nascimento", FILTER_SANITIZE_STRING);
$telefone = filter_input(INPUT_POST, "telefone", FILTER_SANITIZE_STRING);
$classe = filter_input(INPUT_POST, "classe", FILTER_SANITIZE_STRING);
$nome_da_classe = filter_input(INPUT_POST, "nome_da_classe", FILTER_SANITIZE_STRING);

// Preparando a consulta SQL para inserção de dados
$stmt = $link->prepare("INSERT INTO class(codigo, nome, data_de_nascimento, telefone, classe, nome_da_classe) VALUES (?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($link->error));
}

// Ligando os parâmetros
$stmt->bind_param("isssss", $codigo, $nome, $data_de_nascimento, $telefone, $classe, $nome_da_classe);

// Executando a consulta
if ($stmt->execute()) {
    $_SESSION['msg'] = "<p class='center green-text'>Classe Cadastrada com sucesso!</p>";
    header("Location: navbar_classe.php");
    exit(); // Sempre use exit após um redirecionamento
} else {
    $_SESSION['msg'] = "<p class='center red-text'>Erro ao cadastrar a classe: " . htmlspecialchars($stmt->error) . "</p>";
}

// Fechar a declaração
$stmt->close();

// Fechar a conexão
$link->close();
?>
