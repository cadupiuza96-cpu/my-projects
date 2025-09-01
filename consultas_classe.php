<?php
session_start();
include_once 'conexao_classe.php';

// Verifica se a conexão foi estabelecida
if (!$link) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

// Prepara e executa a consulta SQL
$querySelect = $link->query("SELECT id_classe, codigo, nome, data_de_nascimento, telefone, classe, nome_da_classe FROM class");

// Verifica se a consulta foi executada corretamente
if (!$querySelect) {
    die("Erro na consulta: " . $link->error);
}

// Exibe os resultados
?>

<?php include_once 'includes/header_classe.inc.php'; ?>

<div class="row container">
    <div class="col s12">
        <h5 class="light">Classes Consulta</h5><hr>

        <div class="panel-body">
            <div align="center">
                <p class="clearfix">
                    <img src="imagens/download (4).png" class="img-responsive" id="logo" alt="responsive image" width="180">
                    <h5><a href="login_tela_diretor.php" class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></h5> 
                    
                </p>
            </div>
        </div>

        <table class="striped">
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Nome</th> 
                    <th>Data de Nascimento</th>
                    <th>Telefone</th>
                    <th>Classe</th>
                    <th>Nome da Classe</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($querySelect->num_rows > 0) {
                    // Há dados na tabela
                    while ($registros = $querySelect->fetch_assoc()) {
                        $id_classe = htmlspecialchars($registros["id_classe"]);
                        $codigo = htmlspecialchars($registros['codigo']);
                        $nome = htmlspecialchars($registros['nome']);
                        $data_de_nascimento = htmlspecialchars($registros['data_de_nascimento']);
                        $telefone = htmlspecialchars($registros['telefone']);
                        $classe = htmlspecialchars($registros['classe']);
                        $nome_da_classe = htmlspecialchars($registros['nome_da_classe']);

                        echo "<tr>";
                        echo "<td>$codigo</td>";
                        echo "<td>$nome</td>";
                        echo "<td>$data_de_nascimento</td>";
                        echo "<td>$telefone</td>";
                        echo "<td>$classe</td>";
                        echo "<td>$nome_da_classe</td>";
                        echo "<td><a href='editar_classe.php?id_classe=$id_classe'><i class='material-icons'>edit</i></a></td>";
                        echo "<td><a href='delete_classe.php?id_classe=$id_classe'><i class='material-icons'>delete</i></a></td>";
                        echo "</tr>";
                    }
                } else {
                    // Nenhum dado encontrado
                    echo "<tr><td colspan='7'>Nenhum dado encontrado.</td></tr>";
                }
                ?>

            </tbody>
        </table>
    </div>
</div>

<?php include_once 'includes/footer_classe.inc.php'; ?>
