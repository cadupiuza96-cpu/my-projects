<?php session_start() ?>

<?php include_once 'includes/header.inc.php'?>

<?php include_once 'includes/menu.inc.php'?>




  <!--FORMULARIO DE CADASTRO--->
  <div class="row container">
<p>&nbsp;</p>
<form action="create.php" method="post" class="col s12">
  <fieldset class="formulario" style="padding: 15px">
  <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
<h5 class="ligth center">Matriculas Cadastrar</h5>

<?php
if (isset($_SESSION['msg'])):
  echo $_SESSION['msg'];
endif;
    ?>

<!--CAMPO CODIGO-->
<div class="input-field col s12">
Codigo:
				  <input type="number" class="input-sm form-control" name="codigo" maxlength="40" placeholder="Codigo" required autofocus >
          </div>
<!--CAMPO NOME-->
<div class="input-field col s12">
Nome:
				  <input type="text" class="input-sm form-control" name="nome" maxlength="40" placeholder="Nome Completo" required autofocus >
          </div>

<!--CAMPO NOME DO PAI -->
<div class="input-field col s12">
Nome Do Pai:
				  <input type="text" class="input-sm form-control" name="nome_do_pai" maxlength="40" placeholder="Nome do Pai" required autofocus >
</div>

<!--CAMPO NOME DA MAE -->
<div class="input-field col s12">
Nome Da Mae:
				  <input type="text" class="input-sm form-control" name="nome_da_mae" maxlength="40" placeholder="Nome da Mae" required autofocus >
          </div>

<!--CAMPO NATURALIDADE-->
<div class="input-field col s12">
Naturalidade:
				  <input type="text" class="input-sm form-control" name="naturalidade" maxlength="30" placeholder="Naturalidade" required autofocus>
				</div>

<!--CAMPO DATA DE NASCIMENTO-->
<div class="input-field col s12">
 Data de Nascimento:
				  <input type="date" class="input-sm form-control" name="data_de_nascimento" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
				</div>

<!--GENER0-->
<div class="input-field col s12">
Genero:
<input type="select" class="input-sm form-control" name="genero" maxlength="30" placeholder="Genero" required autofocus>
				
</div>

<!--BI/PASSAPORTE-->	
<div class="input-field col s12">
BI/Passaporte:
				  <input type="text" class="input-sm form-control" name="bi_passaporte" maxlength="13" placeholder="Número de BI" required autofocus>
				</div>	
 
 <!--DATA DE EMISSAO DO BI-->
 <div class="input-field col s12">
 Data de Emissao do BI:       
 <input type="date" class="input-sm form-control" name="data_de_emissao" placeholder="Ex: <?php echo Date("Y");?>-<?php echo Date("m");?>-<?php echo Date("d");?>  " required autofocus>
 </div>

 <!--CAMPO RUA/AVENIDA/BAIRRO-->				
 <div class="input-field col s12">
 Rua/Avenida/Bairro
				  <input type="text" class="input-sm form-control" name="rua_avenida_bairro" maxlength="30" placeholder="Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DA RUA/AVENIDA/BAIRRO---->
<div class="input-field col s12">
Numero da Rua/Avenida/Bairro:
           <input type="number" class="input-sm form-control" name="numero_da_rua_avenida_bairro" maxlength="40" placeholder="Numero da Rua/Avenida/Bairro" required autofocus>
				</div>

<!--CAMPO NUMERO DE TELEFONE---->
<div class="input-field col s12">
Numero de Telefone
           <input type="number" class="input-sm form-control" name="numero_de_telefone" maxlength="9" placeholder="Numero de Telefone" required autofocus>
				</div>

<!--CAMPO CLASSE-->
<div class="input-field col s12">
Classe:
				  <input type="select" class="input-sm form-control" name="classe" maxlength="30" placeholder="Classe" required autofocus>
				</div>

<!--CAMPO VALOR DA MATRICULA-->
<div class="input-field col s12">
  Valor da Matricula:
            <input type="number" class="input-sm form-control" name="valor_da_matricula" maxlength="40" placeholder="valor_da_matricula" required autofocus >
            </div>
            
<div class="input-field col s12">


<!--BOTOES-->
<div class="input-field col s12">
  <input type="submit" value="Cadastrar"  class="btn green">
  <a href="tela_principal.html"class="btn red">cancelar</a>
   

</div>

</fieldset>

</form>

</div>


<?php include_once "includes/footer.inc.php" ?>