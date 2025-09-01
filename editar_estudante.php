<?php
session_start();
include_once "includes/headerestudante.inc.php";

?>
<div class="row container">
    <div class="col s12">
        <h5 class="light">Matriculas Editar</h5><hr>
    </div>
</div>

<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
					<img src="imagens/download (2).png" class="img-responsive" id="logo" alt="responsive image" width="180">
					</p>
					</div></legend>

<?php
include_once 'conexao_estudante.php';
$id =filter_input(INPUT_GET,'id', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id']=$id;
$querySelect=$link->query("select * from aluno where id='$id'");

while($registros = $querySelect->fetch_assoc()):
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

endwhile;

?>
<!--FORMULARIO DE CADASTRO--->
<div class="row container">
<p>&nbsp;</p>
<form action="update_estudante.php" method="post" class="col s12">
  <fieldset class="formulario" style="padding: 15px">
 <!--  <legend><img src="" alt="[imagem]" width="200"></legend>-->
<h5 class="ligth center">Matricula Editar</h5>

<!--CAMPO CODIGO-->
<div class="input-field col s12">
Codigo:
				  <input type="number" class="input-sm form-control" name="codigo" value="<?php echo $codigo ?>" maxlength="40" placeholder="Codigo" required autofocus >    </div>
<!--CAMPO NOME-->
<div class="input-field col s12">
Nome:
				  <input type="text" class="input-sm form-control" name="nome" value="<?php echo $nome ?>" maxlength="40" placeholder="Nome Completo" required autofocus >
          </div>

<!--CAMPO NOME DO PAI -->
<div class="input-field col s12">
Nome Do Pai:
				  <input type="text" class="input-sm form-control" name="nome_do_pai" value="<?php echo $nome_do_pai ?>" maxlength="40" placeholder="Nome do Pai" required autofocus >
</div>

<!--CAMPO NOME DA MAE -->
<div class="input-field col s12">
Nome Da Mae:
				  <input type="text" class="input-sm form-control" name="nome_da_mae" value="<?php echo $nome_da_mae ?>"  maxlength="40" placeholder="Nome da Mae" required autofocus >
          </div>

<!--CAMPO NATURALIDADE-->
<div class="input-field col s12">
Naturalidade:
				  <input type="text" class="input-sm form-control" name="naturalidade" value="<?php echo $naturalidade ?>" maxlength="30" placeholder="Naturalidade" required autofocus>
				</div>

<!--CAMPO DATA DE NASCIMENTO-->
<div class="input-field col s12">
 Data de Nascimento:
				  <input type="date" class="input-sm form-control" name="data_de_nascimento" value="<?php echo $data_de_nascimento ?>" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
				</div>

<!--GENER0-->
<div class="input-field col s12">
Genero:
<input type="text" class="input-sm form-control" name="genero" value="<?php echo $genero ?>" maxlength="30" placeholder="Genero" required autofocus>
				
</div>

<!--BI/PASSAPORTE-->	
<div class="input-field col s12">
BI/Passaporte:
				  <input type="text" class="input-sm form-control" name="bi_passaporte" value="<?php echo $bi_passaporte ?>" maxlength="13" placeholder="Número de BI" required autofocus>
				</div>	
 
 <!--DATA DE EMISSAO DO BI-->
 <div class="input-field col s12">
 Data de Emissao do BI:       
 <input type="date" class="input-sm form-control" name="data_de_emissao" value="<?php echo $data_de_emissao ?>" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
 </div>

 <!--CAMPO RUA/AVENIDA/BAIRRO-->				
 <div class="input-field col s12">
 Rua/Avenida/Bairro
				  <input type="text" class="input-sm form-control" name="rua_avenida_bairro" value="<?php echo $rua_avenida_bairro ?>" maxlength="30" placeholder="Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DA RUA/AVENIDA/BAIRRO---->
<div class="input-field col s12">
Numero da Rua/Avenida/Bairro:
           <input type="number" class="input-sm form-control" name="numero_da_rua_avenida_bairro" value="<?php echo $numero_da_rua_avenida_bairro ?>" maxlength="40" placeholder="Numero da Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DE TELEFONE---->
<div class="input-field col s12">
Numero de Telefone
           <input type="number" class="input-sm form-control" name="numero_de_telefone" value="<?php echo $numero_de_telefone ?>" maxlength="9" placeholder="Numero de Telefone" required autofocus>
				</div>

<!--CAMPO CLASSE-->
<div class="input-field col s12">
Classe:
				  <input type="text" class="input-sm form-control" name="classe" value="<?php echo $classe ?>" maxlength="30" placeholder="Classe" required autofocus>
				</div>

 <!--CAMPO VALOR DA MATRICULA-->
 <div class="input-field col s12">
  Valor da Matricula:
           <input type="number" class="input-sm form-control" name="valor_da_matricula" value="<?php echo $valor_da_matricula ?>" maxlength="40" placeholder="Valor da Matricula" required autofocus>
				</div>

<!--BOTOES-->
<div class="input-field col s12">
  <input type="submit" value="Alterar" class="btn green"> 
<a href="consultas_estudante.php"class="btn red">cancelar</a>
</div>

        

</fieldset>
</form>
</div>



<?php include_once "includes/footer_estudante.inc.php" ?>

<