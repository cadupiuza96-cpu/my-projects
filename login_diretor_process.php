<?php
session_start();
require 'config_diretor.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_diretor = $_POST['usuario_diretor'];
    $senha_diretor = $_POST['senha_diretor'];

    $stmt = $pdo->prepare("SELECT * FROM users_diretor WHERE usuario_diretor = :usuario_diretor");
    $stmt->execute(['usuario_diretor' => $usuario_diretor]);
    $user_diretor = $stmt->fetch();

    if ($user_diretor && password_verify($senha_diretor, $user_diretor['senha_diretor'])) {
        $_SESSION['user_id_diretor'] = $user_diretor['id_diretor'];
        $_SESSION['usuario_diretor'] = $user_diretor['usuario_diretor'];
        header("Location: login_tela_diretor.php");
    } else {
        echo "Invalid username or password";
    }
}
?>
 <ul class="right">
    <li><a href="login_diretor.php"class="dropdown-toggle" data-toggle="dropdown">Voltar <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li> 
  
  </ul>