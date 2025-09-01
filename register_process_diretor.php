<?php
require 'config_diretor.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_diretor = $_POST['usuario_diretor'];
    $senha_diretor = password_hash($_POST['senha_diretor'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users_diretor (usuario_diretor, senha_diretor) VALUES (:usuario_diretor, :senha_diretor)");
    if ($stmt->execute(['usuario_diretor' => $usuario_diretor, 'senha_diretor' => $senha_diretor])) {
        echo "User registered successfully";
    } else {
        echo "Failed to register user";
    }

}

?>
 <ul class="right">
  <li><a href="login_diretor.php" class="dropdown-toggle" data-toggle="dropdown">Menu <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li>  
    
  </ul>