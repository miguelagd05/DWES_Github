
<?php

/*1.Crear*/
$cookiename = "username";
$cookievalue = "Pepe";

/*2. Borrar cookie */

/*Para borrar una cookie ,simplemente tenemos que utilizar:
 la fecha de caducidad de la cookie
 que habíamos establecido con la función setcookie()
 ¡Ojo! Hay que usar la misma ruta con la que se creó la cookie,
 de lo contrario la cookie no se va a eliminar
 
 */
setcookie($cookiename,$cookievalue,$time() - 3600, "/" )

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
if (isset($_COOKIE[$cookiename])) {

    echo "Cookie: " . $cookiename . "se ha eliminado correctamente del cliente <br>";
    echo "Valor:  " . $cookievalue . htmlspecialchars($_COOKIE[$cookiename]);
    
    setcookie($cookiename,$cookievalue);
}

else {

echo "Cookie: ". $cookiename . " no se ha borrado del cliente <br>";

}

?>
</body>
</html>