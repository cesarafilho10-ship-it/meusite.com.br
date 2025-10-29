<?php
function conecta ($usuario, $senha) {
    if ($usuario === "admin" && $senha === "1234") {
        header ("location: painel.php");
        exit;
   } else {
        $msg = "Usuario ou senha inválidos!"; 
        header("Location: index.php?msg=$msg");
        exit;
   }
}
?>

