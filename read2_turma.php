<?php
include_once ("conexao_turma.php");
$querySelect=$link->query("select * from turma");
while($registros = $querySelect->fetch_assoc()):
    $id_turma= $registros["id_turma"];
    $codigo=$registros['codigo'];
    $nome_da_turma =$registros['nome_da_turma'];
    $numero_da_turma =$registros['numero_da_turma'];
    $classe= $registros ['classe'];
   
    echo"<tr>";
    echo "<td>$codigo</td>
    <td>$nome_da_turma</td>
    <td>$numero_da_turma</td>
    <td>$classe</td>";

   

    echo "</tr>";
endwhile;
