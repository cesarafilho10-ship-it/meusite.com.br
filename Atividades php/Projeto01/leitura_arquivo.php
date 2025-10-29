<?php
$arquivo = fopen("dados.txt", "r");
while(!feot($arquivo)) {
    echo fgets($arquivo) . "<br>";   
}
fclose($arquivo);
?>
