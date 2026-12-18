<?php

/*Sesiones*/
/*
    Las variables de sesión almacenan información sobre un único usuario
    y están disponibles en todas las páginas de una aplicación.

    Cuando trabajas con una aplicación, la abres, realizas cambios y luego la cierras.
    Esto es muy similar a una sesión: el ordenador sabe quién eres,sabe cuándo inicias 
    la aplicación y cuándo la cierras.Pero en Internet hay un problema: el servidor web 
    no sabe quién eres, ni que haces, porque la dirección HTTP no mantiene el estado.

    Las variables de sesión solucionan ese problema  almacenando la información del usuario
    que se puede utilizar en varias páginas (por ejemplo, inicios de sesión de usuario,
    carritos de la compra...).

    Por omisión, las variables de sesión duran hasta que el usuario cierra el navegador.
    ¡Ojo! Si se necesita almacenar los datos de manera permanente, habría que guardarlos 
    en una base de datos.

    Funciones de sesión de PHP:
    - session_start(): Inicia una nueva sesión.
    - $_SESSION: Almacena y accede a las variables de sesión.
    - unset(): Elimina una variable de sesión específica (por ejemplo, unset($_SESSION["favcolor"]))
    - session_destroy(): Destruye todos los datos asociados con la sesión actual.
    - session_unset(): Libera todas las variables de sesión.
*/

/*1.Iniciar una sesión*/

/*
La función session_start() inicia una sesión

¡Ojo! Esta función debe llamarse al principio de cada script php,
antes de cualquier salida HTML o espacio en blanco
La variable superglobal $_SESSION se utiliza para:
    -Almacenar
    -Acceder
    a las variables de sesión disponibles en el script actual.
*/

/* Iniciamos la sesión */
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

    $_SESSION["favcolor"] =  "amarillo";
    $_SESSION["favanimal"] = "gato";
    echo "Las variables de sesión están establecidas."

    ?>


</body>
</html>
