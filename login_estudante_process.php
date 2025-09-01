<?php
session_start();
require 'config_estudante.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_estudante = $_POST['usuario_estudante'];
    $senha_estudante = $_POST['senha_estudante'];

    $stmt = $pdo->prepare("SELECT * FROM users_estudante WHERE usuario_estudante = :usuario_estudante");
    $stmt->execute(['usuario_estudante' => $usuario_estudante]);
    $user_estudante = $stmt->fetch();

    if ($user_estudante && password_verify($senha_estudante, $user_estudante['senha_estudante'])) {
        $_SESSION['user_id_estudante'] = $user_estudante['id_estudante'];
        $_SESSION['usuario_estudante'] = $user_estudante['usuario_estudante'];
        header("Location: login_tela_estudante.php");
    } else {
        echo "Invalid username or password";
    }
}
?>
 <ul class="right">
    <li><a href="login_estudante.php"class="dropdown-toggle" data-toggle="dropdown">Voltar <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li> 
  
  </ul>