<?php
session_start();
include_once("conexao_vagas.php");
$codigo_vagas = filter_input(INPUT_POST, "codigo_vagas", FILTER_SANITIZE_NUMBER_INT);
$nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$data_da_vaga = filter_input(INPUT_POST, "data_da_vaga", FILTER_SANITIZE_NUMBER_INT);
$telefone = filter_input(INPUT_POST, "telefone", FILTER_SANITIZE_NUMBER_INT);
$classe = filter_input(INPUT_POST, "classe", FILTER_SANITIZE_STRING);
$numero_da_vaga = filter_input(INPUT_POST, "numero_da_vaga", FILTER_SANITIZE_NUMBER_INT);


$queryInsert = $link->query("INSERT INTO vagas (codigo_vagas,nome,data_da_vaga,telefone, classe,numero_da_vaga)
 VALUES ('$codigo_vagas', '$nome', '$data_da_vaga', '$telefone', '$classe', '$numero_da_vaga')");

$affected_rows = mysqli_affected_rows($link);

if ($affected_rows > 0) :
    $_SESSION['msg'] = "<p class='center green-text'>".'Vaga Cadastrada com sucesso!'."<br>";
    header("Location: navbar_vagas.php");
endif;
?>

