<?php session_start() ?>

<?php include_once 'includes/header_estudante.inc.php'?>




  <!--FORMULARIO DE CADASTRO--->
  <div class="row container">
<p>&nbsp;</p>
<form action="create_estudante.php"  method="post" enctype="multipart/form-data">
   	<div class="panel panel-table">
				 		<p class="clearfix">	
							<h2><div  class="panel-primary panel-heading text-center" class="panel-title "  ></h>
						</p>

					</div>
					<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
					
					</p>
					</div>
  <fieldset class="formulario" style="padding: 15px">
  <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
<h1 class="ligth center">Matriculas Cadastrar</h1>
<br>
<?php
if (isset($_SESSION['msg'])):
  echo $_SESSION['msg'];
endif;
    ?>
<br>
<!--CAMPO CODIGO-->
<div class="input-field col s12">
<h3>Codigo:</h3>
				  <input type="number" class="input-sm form-control" name="codigo" maxlength="40" placeholder="Codigo" required autofocus >
          </div>
<!--CAMPO NOME-->
<div class="input-field col s12">
<h3>Nome:</h3>
				  <input type="text" class="form-control" name="nome" maxlength="40" placeholder="Nome Completo" required autofocus >
          </div>

<!--CAMPO NOME DO PAI -->
<div class="input-field col s12">
<h3>Nome do Pai:</h3>
				  <input type="text" class="input-sm form-control" name="nome_do_pai" maxlength="40" placeholder="Nome do Pai" required autofocus >
</div>

<!--CAMPO NOME DA MAE -->
<div class="input-field col s12">
<h3>Nome do Mae:</h3>
				  <input type="text" class="input-sm form-control" name="nome_da_mae" maxlength="40" placeholder="Nome da Mae" required autofocus >
          </div>

<!--CAMPO NATURALIDADE-->
<div class="input-field col s12">
<h3>Naturalidade:</h3>
				  <input type="text" class="input-sm form-control" name="naturalidade" maxlength="30" placeholder="Naturalidade" required autofocus>
				</div>

<!--CAMPO DATA DE NASCIMENTO-->
<div class="input-field col s12">
 <h3>Data de Nascimento:</h3>
				  <input type="date" class="input-sm form-control" name="data_de_nascimento" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
				</div>

<!--GENER0-->
<div class="input-field col s12">
<h3>Genero:</h3>
<input type="select" class="input-sm form-control" name="genero" maxlength="30" placeholder="Genero" required autofocus>
				
</div>

<!--BI/PASSAPORTE-->	
<div class="input-field col s12">
<h3>BI/Passaporte:</h3>
				  <input type="text" class="input-sm form-control" name="bi_passaporte" maxlength="13" placeholder="Número de BI" required autofocus>
				</div>	
 
 <!--DATA DE EMISSAO DO BI-->
 <div class="input-field col s12">
 <h3>Data de Emissao do BI:</h3>       
 <input type="date" class="input-sm form-control" name="data_de_emissao" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
 </div>

 <!--CAMPO RUA/AVENIDA/BAIRRO-->				
 <div class="input-field col s12">
 <h3>Rua/Avenida/Bairro:</h3>
				  <input type="text" class="input-sm form-control" name="rua_avenida_bairro" maxlength="30" placeholder="Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DA RUA/AVENIDA/BAIRRO---->
<div class="input-field col s12">
<h3>Numero da Rua/Avenida/Bairro:</h3>
           <input type="number" class="input-sm form-control" name="numero_da_rua_avenida_bairro" maxlength="40" placeholder="Numero da Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DE TELEFONE---->
<div class="input-field col s12">
<h3>Numero de Telefone:</h3>
           <input type="number" class="input-sm form-control" name="numero_de_telefone" maxlength="9" placeholder="Numero de Telefone" required autofocus>
				</div>

<!--CAMPO CLASSE-->
<div class="input-field col s12">
<h3>Classe:</h3>
				  <input type="select" class="input-sm form-control" name="classe" maxlength="30" placeholder="Classe" required autofocus>
				</div>

<!--CAMPO VALOR DA MATRICULA-->
<div class="input-field col s12">
 <h3> Valor da Matricula:</h3>
            <input type="number" class="input-sm form-control" name="valor_da_matricula" maxlength="40" placeholder="valor_da_matricula" required autofocus >
            </div>
			

<div class="input-field col s12">


<!--BOTOES-->
<br>
<div class="input-field col s12">
<input type="submit" value="Cadastrar"  class="st">
 <a href="login_tela_estudante.php" class="st">cancelar</a>
   
</div>

</fieldset>

</form>

</div>


<?php include_once "includes/footer_estudante.inc.php" ?>