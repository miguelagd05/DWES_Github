<?php

/*1.Recuperamos la sesión*/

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
    // 1. Hacemos el unset
    session_unset();
    // 2. Destruimos la sesión
    session_destroy();
    ?>


</body>
</html>
