<?php
session_start();
include_once "includes/headerestudante.inc.php";

?>
<div class="row container">
    <div class="col s12">
        <h5 class="light">Vagas Editar</h5><hr>
    </div>
</div>

<div class="panel-body"> 
    <div align="center">
        <p class="clearfix">
            <img src="imagens/download (2).png" class="img-responsive" id="logo" alt="responsive image" width="180">
        </p>
    </div>
</div>

<?php
include_once 'conexao_vagas.php';
$id_vagas = filter_input(INPUT_GET, 'id_vagas', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id_vagas'] = $id_vagas;
$querySelect = $link->query("SELECT * FROM vagas WHERE id_vagas='$id_vagas'");

$registros = $querySelect->fetch_assoc();
if ($registros) {
    $codigo_vagas = $registros['codigo_vagas'];
    $nome = $registros['nome'];
    $data_da_vaga = $registros['data_da_vaga'];
    $telefone = $registros['telefone'];
    $classe = $registros['classe'];
    $numero_da_vaga = $registros['numero_da_vaga'];
}
?>

<!-- FORMULÁRIO DE CADASTRO -->
<div class="row container">
    <p>&nbsp;</p>
    <form action="update_vagas.php" method="post" class="col s12">
        <fieldset class="formulario" style="padding: 15px">
            <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
            <h5 class="light center">Vagas Editar</h5>

            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                unset($_SESSION['msg']);
            endif;
            ?>

            <!-- CAMPO CÓDIGO VAGAS -->
            <div class="input-field col s12">
                Codigo Vagas:
                <input type="number" class="input-sm form-control" name="codigo_vagas" value="<?php echo htmlspecialchars($codigo_vagas); ?>" placeholder="Codigo Vagas" required autofocus>
            </div>
            
  <!-- CAMPO NOME -->
  <div class="input-field col s12">
                Nome:
                <input type="text" class="input-sm form-control" name="nome" value="<?php echo htmlspecialchars($nome); ?>" placeholder="Nome" required autofocus>
            </div>
            <!-- DATA DA VAGA -->
            <div class="input-field col s12">
                Data da Vaga:
                <input type="date" class="input-sm form-control" name="data_da_vaga" value="<?php echo htmlspecialchars($data_da_vaga); ?>" required autofocus>
            </div>

            <!-- CAMPO NÚMERO DE TELEFONE -->
            <div class="input-field col s12">
                Telefone:
                <input type="text" class="input-sm form-control" name="telefone" value="<?php echo htmlspecialchars($telefone); ?>" placeholder="Telefone" required autofocus>
            </div>

            <!-- CAMPO CLASSE -->
            <div class="input-field col s12">
            Classe:
				  <input type="select" class="input-sm form-control" name="classe" value="<?php echo htmlspecialchars($classe); ?>" placeholder="Classe" required autofocus>
            </div>

            <!-- CAMPO NÚMERO DE VAGAS -->
            <div class="input-field col s12">
                Número da Vaga:
                <input type="number" class="input-sm form-control" name="numero_da_vaga" value="<?php echo htmlspecialchars($numero_da_vaga); ?>" placeholder="Número da Vaga" required autofocus>
            </div>

            <!-- BOTÕES -->
            <div class="input-field col s12">
                <input type="submit" value="Alterar" class="btn green">
                   <a href="consultas_vagas.php"class="btn red">cancelar</a>
   

            </div>

        </fieldset>
    </form>
</div>

<?php include_once "includes/footer_vagas.inc.php"; ?>
