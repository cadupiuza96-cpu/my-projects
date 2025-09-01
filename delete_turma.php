<?php
include_once "conexao_turma.php";

$id_turma=filter_input(INPUT_GET,"id_turma",FILTER_SANITIZE_NUMBER_INT);
$queryDelete= $link->query( "delete from turma where id_turma='$id_turma'");
$affected_rows=mysqli_affected_rows($link);
if(mysqli_affected_rows($link) > 0):
header("Location:consultas_turma.php");

endif;