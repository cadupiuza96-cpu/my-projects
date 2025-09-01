<?php
session_start();

// Habilitar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once("conexao_turma.php");

// Obtendo e filtrando os dados do formulário
$codigo = filter_input(INPUT_POST, "codigo", FILTER_SANITIZE_NUMBER_INT);
$nome_da_turma = filter_input(INPUT_POST, "nome_da_turma", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$numero_da_turma = filter_input(INPUT_POST, "numero_da_turma", FILTER_SANITIZE_NUMBER_INT);
$classe = filter_input(INPUT_POST, "classe", FILTER_SANITIZE_STRING);

// Verifica se os dados foram obtidos corretamente
if ($codigo === null || $nome_da_turma === null || $numero_da_turma === null || $classe === null) {
    $_SESSION['msg'] = "<p class='center red-text'>Dados do formulário inválidos.</p>";
    header("Location: formulario_turma.php"); // Redireciona para o formulário
    exit();
}

// Preparando a consulta SQL para inserção de dados
$stmt = $link->prepare("INSERT INTO turma (codigo, nome_da_turma, numero_da_turma, classe) VALUES (?, ?, ?, ?)");

if ($stmt === false) {
    die('Prepare failed: ' . htmlspecialchars($link->error));
}

// Ligando os parâmetros
$stmt->bind_param("isis", $codigo, $nome_da_turma, $numero_da_turma, $classe);

// Executando a consulta
if ($stmt->execute()) {
    $_SESSION['msg'] = "<p class='center green-text'>Turma cadastrada com sucesso!</p>";
    header("Location: navbar_turma.php");
    exit(); // Sempre use exit após um redirecionamento
} else {
    $_SESSION['msg'] = "<p class='center red-text'>Erro ao cadastrar a turma: " . htmlspecialchars($stmt->error) . "</p>";
    header("Location: formulario_turma.php"); // Redireciona para o formulário em caso de erro
    exit(); // Sempre use exit após um redirecionamento
}

// Fechar a declaração
$stmt->close();

// Fechar a conexão
$link->close();
?>
