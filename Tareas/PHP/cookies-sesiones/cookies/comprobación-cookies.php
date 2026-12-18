
<?php

/*1.Comprobar "cookie" */


/*
Vamos a crear un peuqeño script para comprobar si las cookies están habilitadas.
Este script:
1. Primero intenta crear la cookie de prueba con la función setcookie()
2. Y, a continuaciíon, recarga la página con la función: header()

El navegador devuelva la cookie con las siguiente solicitud,por este motivo,
la comprobación se realiza después de la recarga de la página
*/

/*2. Recuperar "cookie"*/
/*
La variable superglobal $_COOKIE
nos permite recuperar el valor de una cookie
*/


$cookiename = "testcookie";
$cookievalue = "test";
$cookietime = time() + 3600;
$cookiepath = "/";

if(!isset($_GET["checked"])){
setcookie($cookiename,$cookievalue,$cookietime,$cookiepath);
header("Localización: " . $_SERVER["PHP_SELF"] . "?checked=1" );
exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<body>    
<?php
if (isset($_COOKIE["$testcookie"])) {

    echo "Las cookies están habilitadas";
    
} else {

echo "Las cookies están deshabilitadas";

}

?>
</body>
</html>