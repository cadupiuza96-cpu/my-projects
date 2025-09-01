<?php
include_once ("conexao.php");
$querySelect=$link->query("select * from aluno");
while($registros = $querySelect->fetch_assoc()):
    $id= $registros["id"];
    $codigo=$registros['codigo'];
    $nome=$registros['nome'];
    $nome_do_pai=$registros['nome_do_pai'];
    $nome_da_mae=$registros['nome_da_mae'];
    $naturalidade= $registros['naturalidade'];
    $data_de_nascimento= $registros['data_de_nascimento'];
    $genero= $registros['genero'];
    $bi_passaporte= $registros ['bi_passaporte'];
    $data_de_emissao= $registros ['data_de_emissao'];
   $rua_avenida_bairro= $registros ['rua_avenida_bairro'];
    $numero_da_rua_avenida_bairro= $registros ['numero_da_rua_avenida_bairro'];
    $numero_de_telefone= $registros ['numero_de_telefone'];
    $classe= $registros ['classe'];
    $valor_da_matricula= $registros['valor_da_matricula'];

    echo"<tr>";
    echo "<td>$codigo</td><td>$nome</td><td>$nome_do_pai</td><td>$nome_da_mae</td><td>
    $naturalidade</td><td>$data_de_nascimento</td><td>$genero</td><td>
    $bi_passaporte</td><td>$data_de_emissao</td><td>$rua_avenida_bairro</td><td>
    $numero_da_rua_avenida_bairro</td><td>$numero_de_telefone</td><td>$classe</td><td>$valor_da_matricula</td>";
    
    echo "<td><a href='editar.php?id=$id'><i class='material-icons'>edit</i></a></td>";
    echo "<td><a href='delete.php?id=$id'><i class='material-icons'>delete</i></a></td>";
    
   

    echo "</tr>";
endwhile;