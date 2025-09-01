<?php session_start() ?>

<?php include_once 'includes/header_turma.inc.php'?>





  <!--FORMULARIO DE CADASTRO--->
  <div class="row container">
<p>&nbsp;</p>
<form action="create_estudante.php"  method="post" enctype="multipart/form-data">
   	<div class="panel panel-table">
				 		<p class="clearfix">	
							<h2><div  class="panel-primary panel-heading text-center" class="panel-title "  >
						</p>

					</div>
					<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
					
					</p>
					</div>
  <fieldset class="formulario" style="padding: 15px">
  <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
  <h1 class="ligth center">Turmas Cadastrar</h1>
  <br>
<?php
if (isset($_SESSION['msg'])):
  echo $_SESSION['msg'];
endif;
    ?>

<!--CAMPO CODIGO-->
<div class="input-field col s12">
<h3>Codigo:</h3>
				  <input type="number" class="input-sm form-control" name="codigo" maxlength="40" placeholder="Codigo" required autofocus >
          </div>

          
<!--CAMPO NOME DA TURMA-->
<div class="input-field col s12">
<h3>Nome da Turma:</h3>
				  <input type="text" class="input-sm form-control" name="nome_da_turma" maxlength="40" placeholder="Nome da Turma" required autofocus >
          </div>


<!--NUMERO DA TURMA-->
<div class="input-field col s12">
<h3>Numero da Turma:</h3>
				  <input type="number" class="input-sm form-control" name="numero_da_turma" maxlength="30" placeholder="Numero_Da_Turma" required autofocus>
				</div>


<!--CAMPO CLASSE-->
<div class="input-field col s12">
<h3>Classe:</h3>
				  <input type="select" class="input-sm form-control" name="classe" maxlength="30" placeholder="Classe" required autofocus>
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


<?php include_once "includes/footer_turma.inc.php" ?>