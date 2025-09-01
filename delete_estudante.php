<?php
include_once "conexao_estudante.php";

$id=filter_input(INPUT_GET,"id",FILTER_SANITIZE_NUMBER_INT);
$queryDelete= $link->query( "delete from aluno where id='$id'");
$affected_rows=mysqli_affected_rows($link);
if(mysqli_affected_rows($link) > 0):
header("Location:consultas_estudante.php");

endif;