<?php
require 'config_estudante.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_estudante = $_POST['usuario_estudante'];
    $senha_estudante= password_hash($_POST['senha_estudante'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users_estudante (usuario_estudante, senha_estudante) VALUES (:usuario_estudante, :senha_estudante)");
    if ($stmt->execute(['usuario_estudante' => $usuario_estudante, 'senha_estudante' => $senha_estudante])) {
        echo "Usuario Registrado com Sucesso";
    } else {
        echo "Falhou em Registrar Usuario";
    }

}

?>
 <ul class="right">
  <li><a href="login_estudante.php" class="dropdown-toggle" data-toggle="dropdown">Menu <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li>  
    
  </ul>