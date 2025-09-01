<?php
if (isset($_SESSION['msg'])):
    echo $_SESSION['msg'];
    unset($_SESSION['msg']); // Limpar a mensagem após exibi-la
endif;

?>
