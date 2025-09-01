<?php
session_start();
include_once "includes/header_classe.inc.php";
include_once "includes/menu_classe.inc.php";
?>
<div class="row container">
    <div class="col s12">
        <h5 class="light">Classes Editar</h5><hr>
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
include_once 'conexao_classe.php';
$id_classe = filter_input(INPUT_GET, 'id_classe', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id_classe'] = $id_classe;

// Verifica se a conexão foi estabelecida
if (!$link) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

// Prepara e executa a consulta SQL
$querySelect = $link->prepare("SELECT * FROM class WHERE id_classe = ?");
$querySelect->bind_param("i", $id_classe);
$querySelect->execute();
$result = $querySelect->get_result();

// Verifica se a consulta retornou resultados
if ($result->num_rows > 0) {
    $registros = $result->fetch_assoc();
    $codigo = htmlspecialchars($registros['codigo'], ENT_QUOTES, 'UTF-8');
    $nome = htmlspecialchars($registros['nome'], ENT_QUOTES, 'UTF-8');
    $data_de_nascimento = htmlspecialchars($registros['data_de_nascimento'], ENT_QUOTES, 'UTF-8');
    $telefone = htmlspecialchars($registros['telefone'], ENT_QUOTES, 'UTF-8');
    $classe = htmlspecialchars($registros['classe'], ENT_QUOTES, 'UTF-8');
    $nome_da_classe = htmlspecialchars($registros['nome_da_classe'], ENT_QUOTES, 'UTF-8');
} else {
    die("Classe não encontrada.");
}

// Fecha a conexão com o banco de dados
$link->close();
?>

<!-- FORMULÁRIO DE EDIÇÃO -->
<div class="row container">
    <p>&nbsp;</p>
    <form action="update_classe.php" method="post" class="col s12">
        <fieldset class="formulario" style="padding: 15px">
            <legend><img src="imagens/download (5).png" alt="[imagem]" width="180"></legend>
            <h5 class="light center">Classe Editar</h5>

            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                unset($_SESSION['msg']); // Limpa a mensagem após exibição
            endif;
            ?>

            <!-- CAMPO CÓDIGO -->
            <div class="input-field col s12">
                <label for="codigo">Código:</label>
                <input type="number" id="codigo" name="codigo" value="<?php echo $codigo; ?>" class="input-sm form-control" placeholder="Código" required autofocus>
            </div>

            <!-- CAMPO NOME -->
            <div class="input-field col s12">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" class="input-sm form-control" placeholder="Nome" required autofocus>
            </div>

            <!-- DATA DE NASCIMENTO -->
            <div class="input-field col s12">
                <label for="data_de_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_de_nascimento" name="data_de_nascimento" value="<?php echo $data_de_nascimento; ?>" class="input-sm form-control" required autofocus>
            </div>

            <!-- CAMPO TELEFONE -->
            <div class="input-field col s12">
                <label for="telefone">Telefone:</label>
                <input type="number" id="telefone" name="telefone" value="<?php echo $telefone; ?>" class="input-sm form-control" placeholder="Telefone" required autofocus>
            </div>

            <!-- CAMPO CLASSE -->
            <div class="input-field col s12">
                <label for="classe">Classe:</label>
                <input type="text" id="classe" name="classe" value="<?php echo $classe; ?>" class="input-sm form-control" placeholder="Classe" required autofocus>
            </div>
              <!-- CAMPO NOME DA CLASSE -->
              <div class="input-field col s12">
                <label for="classe">Nome da Classe:</label>
                <input type="text" id="nome_da_classe" name="nome_da_classe" value="<?php echo $nome_da_classe; ?>" class="input-sm form-control" placeholder="Nome da Classe" required autofocus>
            </div>


            <!-- BOTÕES -->
            <div class="input-field col s12">
                <input type="submit" value="Alterar" class="btn green">
                <a href="consultas_classe.php"class="btn red">cancelar</a>
            </div>
        </fieldset>
    </form>
</div>

<?php include_once "includes/footer_classe.inc.php"; ?>
