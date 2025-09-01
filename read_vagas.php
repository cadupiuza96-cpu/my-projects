<?php
include_once ("conexao_vagas.php");
$querySelect=$link->query("select * from vagas");
while($registros = $querySelect->fetch_assoc()):
    $id_vagas= $registros["id_vagas"];
    $nome= $registros["nome"];
    $codigo_vagas=$registros['codigo_vagas'];
    $data_da_vaga =$registros['data_da_vaga'];
    $telefone= $registros ['telefone'];
    $classe= $registros ['classe'];
    $numero_da_vaga= $registros['numero_da_vaga'];

    echo"<tr>";
    echo 
    "<td>$codigo_vagas</td>
    <td>$nome</td>
    <td>$data_da_vaga</td>
    <td>$telefone</td>
    <td>$classe</td>
    <td>$numero_da_vaga</td>";
    
    echo "<td><a href='editar_vagas.php?id_vagas=$id_vagas'><i class='material-icons'>edit</i></a></td>";
    
    echo "<td><a href='delete_vagas.php?id_vagas=$id_vagas'><i class='material-icons'>delete</i></a></td>";
    
   

    echo "</tr>";
endwhile;
