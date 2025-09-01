<?php

include_once("conexao_estudante.php");
 include_once ("includes/headerestudante.inc.php");

// Recuperar estudantes com status 'pendente'
$result = $link->query("SELECT * FROM aluno WHERE status = 'pendente'");
?>

<h2>Estudantes Pendentes de Aprovação</h2>
<table border="1">
  <tr>
  <th>Codigo</th>
   <th>Nome</th>
   <th>Nome do Pai</th>
   <th>Nome da Mae</th> 
   <th>Naturalidade</th>
   <th>Data de Nascimento</th>
   <th>Genero</th>
   <th>BI/Passaporte</th>
   <th>Data de Emissao</th>
   <th>Rua/Avenida/Bairro</th>
   <th>Numero da Rua/Avenida/Bairro</th> 
   <th>Telefone</th>
   <th>Classe</th>
   <th>Valor da Matricula</th> 
    <th>Ações</th>
  </tr>
  
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['codigo']; ?></td>
      <td><?php echo $row['nome']; ?></td>
      <td><?php echo $row['nome_do_pai']; ?></td>
      <td><?php echo $row['nome_da_mae']; ?></td>
      <td><?php echo $row['naturalidade']; ?></td>
      <td><?php echo $row['data_de_nascimento']; ?></td>
      <td><?php echo $row['genero'];?></td>
     <td><?php echo $row ['bi_passaporte'];?></td>
     <td><?php echo $row ['data_de_emissao'];?></td>
     <td><?php echo $row['rua_avenida_bairro'];?></td>
     <td><?php echo $row ['numero_da_rua_avenida_bairro'];?></td>
     <td><?php echo $row ['numero_de_telefone'];?></td>
     <td><?php echo $row ['classe'];?></td>
     <td><?php echo $row ['valor_da_matricula'];?></td>
     
      <td>
        <a href="aprovar_estudante.php?codigo=<?php echo $row['codigo']; ?>">Aprovar</a>
        <a href="reprovar_estudante.php?codigo=<?php echo $row['codigo']; ?>">Rejeitar</a>
        
      </td>
    </tr>
  <?php endwhile; ?>
  
</table>
<h4><a href="login_tela_diretor.php" class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></h4> 