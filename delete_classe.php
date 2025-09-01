<?php
include_once "conexao_classe.php";

$id_classe=filter_input(INPUT_GET,"id_classe",FILTER_SANITIZE_NUMBER_INT);
$queryDelete= $link->query( "delete from class where id_classe='$id_classe'");
$affected_rows=mysqli_affected_rows($link);
if(mysqli_affected_rows($link) > 0):
header("Location:consultas_classe.php");

endif;