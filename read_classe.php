<?php
include_once ("conexao_classe.php");
$querySelect=$link->query("select * from class");
while($registros = $querySelect->fetch_assoc()):
   
    $id_classe= $registros["id_classe"];
    $codigo=$registros['codigo'];
    $data_de_nascimento =$registros['data_de_nascimento'];
    $telefone= $registros ['telefone'];
    $classe= $registros ['classe'];
 
    echo"<tr>";
    
    echo "
    td>$id_classe</td>
    <td>$codigo</td> 
    <td>$data_de_nascimento</td>
    <td>$telefone</td>
    <td>$classe</td>";
    
    echo "<td><a href='editar_classe.php?id_classe=$id_classe'><i class='material-icons'>edit</i></a></td>";
    
    echo "<td><a href='delete_classe.php?id_classe=$id_classe'><i class='material-icons'>delete</i></a></td>";
    
   

    echo "</tr>";
endwhile;
