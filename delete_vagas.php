<?php
include_once "conexao_vagas.php";

$id_vagas=filter_input(INPUT_GET,"id_vagas",FILTER_SANITIZE_NUMBER_INT);
$queryDelete= $link->query( "delete from vagas where id_vagas='$id_vagas'");
$affected_rows=mysqli_affected_rows($link);
if(mysqli_affected_rows($link) > 0):
header("Location:consultas_vagas.php");

endif;