<?php
include 'configpesquisa_vagas.php';


if (isset($_GET['codigo_vagas'])){
$id_vagas=intval($_GET['codigo_vagas']);
$sql="SELECT * FROM vagas where codigo_vagas=$id_vagas"; 
$result=$conn->query($sql);

if ($result->num_rows >0){
$row= $result->fetch_assoc();

echo "Nome: " . $row["nome"] . "<br>";
echo "Data da Vaga: " . $row["data_da_vaga"] . "<br>";
echo "Telefone: " . $row["telefone"] . "<br>";
echo "Classe: " . $row["classe"] . "<br>";
echo "Numero da Vaga: " . $row["numero_da_vaga"] . "<br>";

}else{
    echo "Nenhuma Matricula encontrada com o codigo_vagas $id_vagas";
}
} else {
echo "Codigo nao fornecido.";
}

?>
<ul class="right">
<a href="login_tela_secretaria.php" class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li> 
                                
					
                        <p class="clearfix">   
						
					</p>    
  </ul>
  <style>
   body {
background-color: aliceblue;

  }
   </style>
    




