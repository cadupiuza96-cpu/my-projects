<?php
include 'configpesquisa_classe.php';

if (isset($_GET['codigo'])){
$id_classe=intval($_GET['codigo']);
$sql="SELECT * FROM class where codigo=$id_classe"; 
$result=$conn->query($sql);

if ($result->num_rows >0){
$row= $result->fetch_assoc();
echo "Nome: " . $row["nome"] . "<br>";
echo "Data de Nascimento: " . $row["data_de_nascimento"] . "<br>";
echo "Telefone: " . $row["telefone"] . "<br>";
echo "Classe: " . $row["classe"] . "<br>";
echo "Nome da Classe: " . $row["nome_da_classe"] . "<br>";

}else{
    echo "Nenhuma Classe encontrada com o codigo $id_classe";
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
    




