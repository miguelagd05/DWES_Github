<?php

/*1. Recuperamos la sesión */ 

session_start();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesiones</title>
</head>
<body>
    
    <?php
    // Para cambiar una variable de la sesión solamente tenemos que sobreescribirla
    $_SESSION["favcolor"] = "azul";
    print_r($_SESSION);

    ?>


</body>
</html>
