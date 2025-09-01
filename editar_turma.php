<?php
session_start();
include_once "includes/headerestudante.inc.php";
include_once "includes/menu_turma.inc.php";
?>
<div class="row container">
    <div class="col s12">
        <h5 class="light">Turmas Editar</h5><hr>
    </div>
</div>

<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
					<img src="imagens/download (2).png" class="img-responsive" id="logo" alt="responsive image" width="180">
					</p>
					</div></legend>

<?php
include_once 'conexao_turma.php';
$id_turma =filter_input(INPUT_GET,'id_turma', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id_turma']=$id_turma;
$querySelect=$link->query("select * from turma where id_turma='$id_turma'");

while($registros = $querySelect->fetch_assoc()):
    $id_turma= $registros["id_turma"];
    $codigo=$registros['codigo'];
    $nome_da_turma =$registros['nome_da_turma'];
    $numero_da_turma =$registros['numero_da_turma'];
    $classe= $registros ['classe'];

endwhile;

?>
<!--FORMULARIO DE CADASTRO--->
<div class="row container">
<p>&nbsp;</p>
<form action="update_turma.php" method="post" class="col s12">
  <fieldset class="formulario" style="padding: 15px">
  <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
<h5 class="ligth center">Turma Editar</h5>

<?php
if (isset($_SESSION['msg'])):
  echo $_SESSION['msg'];
endif;
    ?>

<!--CAMPO CODIGO-->
<div class="input-field col s12">
Codigo:
				  <input type="number" class="input-sm form-control" name="codigo" value="<?php echo $codigo ?>" maxlength="40" placeholder="Codigo" required autofocus >    </div>
 <!--CAMPO NOME DA TURMA-->
<div class="input-field col s12">
Nome da Turma:
				  <input type="text" class="input-sm form-control" name="nome_da_turma" value="<?php echo $nome_da_turma ?>" maxlength="40" placeholder="Nome da Turma" required autofocus >
          </div>

<!--CAMPO NUMERO DA TURMA---->
<div class="input-field col s12">
Numero da Turma:
           <input type="number" class="input-sm form-control" name="numero_da_turma" value="<?php echo $numero_da_turma ?>" maxlength="40" placeholder="Numero da Turma" required autofocus>
				</div>

<!--CAMPO CLASSE-->
<div class="input-field col s12">
Classe:
				  <input type="text" class="input-sm form-control" name="classe" value="<?php echo $classe ?>" maxlength="30" placeholder="Classe" required autofocus>
				</div>
           
<div class="input-field col s12">


<!--BOTOES-->
<div class="input-field col s12">
  <input type="submit" value="Alterar"  class="btn green">
      <a href="consultas_turma.php"class="btn red">cancelar</a>
   

</fieldset>
</form>
</div>



<?php include_once "includes/footer_turma.inc.php" ?>

<