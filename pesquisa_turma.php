<?php
include 'configpesquisa_turma.php';

if (isset($_GET['codigo'])){
$id_turma=intval($_GET['codigo']);
$sql="SELECT * FROM turma where codigo=$id_turma"; 
$result=$conn->query($sql);

if ($result->num_rows >0){
$row= $result->fetch_assoc();

echo "Nome da Turma: " . $row["nome_da_turma"] . "<br>";
echo "Numero da Turma: " . $row["numero_da_turma"] . "<br>";
echo "Classe: " . $row["classe"] . "<br>";

}else{
    echo "Nenhuma Matricula encontrada com o codigo $id_turma";
}
} else {
echo "Codigo nao fornecido.";
}

?>
<ul class="right">
<a href="login_tela_diretor.php" class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li> 
                                
					
                        <p class="clearfix">   
						
					</p>    
  </ul>
  <style>
   body {
background-color: aliceblue;

  }
   </style>
    




