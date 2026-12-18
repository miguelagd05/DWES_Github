<?php

/*1.Recuperar la sesión*/

/*
¿Cómo funciona? ¿Cómo sabe que soy yo?
Cuando un suuario visita la página que lleva la función sessión_start(),
PHP comprueba si existe un ID de sesión en el navegador del usuario.
Si no lo encuentra, PHP genera un ID único y aleatorio.
Este ID(almacenado en una cookie llamada PHPSESSID) es la única información
que se guarda en el lado del cliente.
Los datos de la sesión se almacenan de forma segura en el servidor,
normalmente en un archivo temporal.
En la siguiente carga de página, el servidor obtiene el ID de sesión de la cookie
y lo utiliza para cargar los datos de la sesión en la variable superglobal de PHP $_SESSION.
Los datos de la sesión quedan entonces disponibles para el script actual
en todos los ámbitos.
*/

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
    // Forma 1 (Más correcta)
    if(isset($_SESSION["favcolor"])){
    echo "El color favorito es: " . $_SESSION["favcolor"] . "<br>"  ;
    echo "El animal favorito es: " . $_SESSION["favanimal"] . "<br>"  ;
    }
    
    else {

    echo "No se encontraron datos de sesión";

    }

    //Forma 2

    print_r($_SESSION);

    ?>


</body>
</html>
