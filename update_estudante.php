<?php
session_start();
include_once 'conexao_estudante.php';
$id=$_SESSION['id'];

$codigo = filter_input(INPUT_POST, "codigo", FILTER_SANITIZE_NUMBER_INT);
$nome = filter_input(INPUT_POST, "nome", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$nome_do_pai = filter_input(INPUT_POST, "nome_do_pai", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$nome_da_mae = filter_input(INPUT_POST, "nome_da_mae", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$naturalidade = filter_input(INPUT_POST, "naturalidade", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$data_de_nascimento = filter_input(INPUT_POST, "data_de_nascimento", FILTER_SANITIZE_NUMBER_INT);
$genero = filter_input(INPUT_POST, "genero", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$bi_passaporte = filter_input(INPUT_POST, "bi_passaporte", FILTER_SANITIZE_STRING);
$data_de_emissao = filter_input(INPUT_POST, "data_de_emissao", FILTER_SANITIZE_NUMBER_INT);
$rua_avenida_bairro = filter_input(INPUT_POST, "rua_avenida_bairro", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$numero_da_rua_avenida_bairro = filter_input(INPUT_POST, "numero_da_rua_avenida_bairro", FILTER_SANITIZE_NUMBER_INT);
$numero_de_telefone = filter_input(INPUT_POST, "numero_de_telefone", FILTER_SANITIZE_NUMBER_INT);
$classe = filter_input(INPUT_POST, "classe", FILTER_SANITIZE_STRING);
$valor_da_matricula = filter_input(INPUT_POST, "valor_da_matricula", FILTER_SANITIZE_NUMBER_INT);

$queryUpdate=$link->query("update aluno set codigo='$codigo',nome='$nome',nome_do_pai='$nome_do_pai',nome_da_mae='$nome_da_mae', naturalidade='$naturalidade', data_de_nascimento='$data_de_nascimento', genero='$genero', bi_passaporte='$bi_passaporte', data_de_emissao= '$data_de_emissao', rua_avenida_bairro= '$rua_avenida_bairro', numero_da_rua_avenida_bairro='$numero_da_rua_avenida_bairro', numero_de_telefone='$numero_de_telefone', classe='$classe',valor_da_matricula='$valor_da_matricula' where id='$id'");
$affected_rows=mysqli_affected_rows($link);
if($affected_rows> 0):
header ("Location:consultas_estudante.php");
endif;