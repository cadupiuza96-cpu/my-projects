<?php
require 'config_secretaria.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (usuario, senha) VALUES (:usuario, :senha)");
    if ($stmt->execute(['usuario' => $usuario, 'senha' => $senha])) {
        echo "Usuario Registrado com Sucesso";
    } else {
        echo "Falhou em Registrar Usuario";
    }

}

?>
 <ul class="right">
  <li><a href="login.php" class="dropdown-toggle" data-toggle="dropdown">Menu <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li>  
    
  </ul>