<?php
include_once ("conexao.php");

$querySelect=$link->query("select * from mensalidade");
while($registros = $querySelect->fetch_assoc()):
    $id_mensalidade= $registros["id_mensalidade"];
    $codigo=$registros['codigo'];
    $nome=$registros['nome'];
    $classe= $registros ['classe'];
    $ano_lectivo=$registros['ano_lectivo'];
    $data_de_pagamento=$registros['data_de_pagamento'];
    $assinatura= $registros['assinatura'];
    $valor_da_mensalidade= $registros['valor_da_mensalidade'];
    
    echo"<tr>";
    echo "<td>$codigo</td><td>$nome</td><td>$classe</td><td>$ano_lectivo</td><td>$data_de_pagamento</td>
    <td>$assinatura</td><td>$valor_da_mensalidade</td>";

    echo "<td><a href='editar_mensalidade.php?id_mensalidade=$id_mensalidade'><i class='material-icons'>edit</i></a></td>";
    echo "<td><a href='delete_mensalidade.php?id_mensalidade=$id_mensalidade'><i class='material-icons'>delete</i></a></td>";
    
   

    echo "</tr>";
endwhile;