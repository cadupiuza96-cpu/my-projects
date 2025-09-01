<?php session_start() ?>

<?php include_once 'includes/header_vagas.inc.php'?>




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
<h1 class="ligth center">Vagas Cadastrar</h1>

<?php
if (isset($_SESSION['msg'])):
  echo $_SESSION['msg'];
endif;
    ?>

<!--CAMPO CODIGO VAGAS-->
<div class="input-field col s12">
<br>
<h3>Codigo Vaga:</h3>
				  <input type="number" class="input-sm form-control" name="codigo_vagas" maxlength="40" placeholder="Codigo Vagas" required autofocus >
          </div>

 <!--CAMPO NOME-->
<div class="input-field col s12">
<h3>Nome da Classe/Vaga:</h3>
				  <input type="text" class="input-sm form-control" name="nome" maxlength="40" placeholder="Nome Completo" required autofocus >
          </div>
          
 <!--DATA DA VAGA-->
 <div class="input-field col s12">
 <h3>Data da Vaga:</h3>       
 <input type="date" class="input-sm form-control" name="data_da_vaga" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
 </div>

 <!--CAMPO NUMERO DE TELEFONE---->
<div class="input-field col s12">
<h3> Telefone</h3>
           <input type="number" class="input-sm form-control" name="telefone" maxlength="9" placeholder="Telefone" required autofocus>
				</div>


<!--CAMPO CLASSE-->
<div class="input-field col s12">
<h3>Classe:</h3>
				  <input type="select" class="input-sm form-control" name="classe" maxlength="30" placeholder="Classe" required autofocus>
				</div>

    <!--NUMERO DE VAGAS-->
<div class="input-field col s12">
<h3>Numero da Vaga:</h3>
				  <input type="number" class="input-sm form-control" name="numero_da_vaga" maxlength="30" placeholder="Numero_Da_Vaga" required autofocus>
				</div>

                
<div class="input-field col s12">

<br>
<!--BOTOES-->
<div class="input-field col s12">
  <input type="submit" value="Cadastrar"  class="st">
  <a href="login_tela_secretaria.php"class="st">cancelar</a>
   
 
</div>

</fieldset>

</form>

</div>


<?php include_once "includes/footer_vagas.inc.php" ?>