<?php
include 'configpesquisa_estudante.php';



if (isset($_GET['codigo'])){
$id=intval($_GET['codigo']);
$sql="SELECT * FROM aluno where codigo=$id"; 
$result=$conn->query($sql);

if ($result->num_rows >0){
$row= $result->fetch_assoc();
echo "Nome: " . $row["nome"] . "<br>";
echo "Nome do Pai: " . $row["nome_do_pai"] . "<br>";
echo "Nome da Mae: " . $row["nome_da_mae"] . "<br>";
echo "Naturalidade: " . $row["naturalidade"] . "<br>";
echo "Data de Nascimento: " . $row["data_de_nascimento"] . "<br>";
echo "Genero: " . $row["genero"] . "<br>";
echo "BI/Passaporte: " . $row["bi_passaporte"] . "<br>";
echo "Data de Emissao: " . $row["data_de_emissao"] . "<br>";
echo "Rua/Avenida/Bairro: " . $row["rua_avenida_bairro"] . "<br>";
echo " Numero da Rua/Avenida/Bairro: " . $row["numero_da_rua_avenida_bairro"] . "<br>";
echo "Numero de Telefone: " . $row["numero_de_telefone"] . "<br>";
echo "Classe: " . $row["classe"] . "<br>";
echo "Valor da Matricula: " . $row["valor_da_matricula"] . "<br>";
echo "Status: " . $row["status"] . "<br>";

}else{
    echo "Nenhuma Matricula encontrada com o codigo $id";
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
    




