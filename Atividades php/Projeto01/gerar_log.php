<?php
file_put_contents("log.txt",
   "Usuario acessou em " . 
    date("d/m/y H:i:s") . 
    "\n" , FILE_APPEND);
?>