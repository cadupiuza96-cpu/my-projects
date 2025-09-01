<?php
include_once("conexao_estudante.php");

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_SANITIZE_NUMBER_INT);

if ($codigo) {
    $stmt = $link->prepare("UPDATE aluno SET status = 'rejeitado' WHERE codigo = ?");
    $stmt->bind_param("i", $codigo);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "<p class='center green-text'>Estudante rejeitado com sucesso!</p>";
    } else {
        $_SESSION['msg'] = "<p class='center red-text'>Erro ao rejeitar estudante: " . $link->error . "</p>";
    }
}

header("Location: painel_secretaria.php"); // Redirecionar para o painel da secretaria
exit();
?>
