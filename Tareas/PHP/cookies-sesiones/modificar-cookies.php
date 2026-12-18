
<?php

/*1.Crear*/
$cookiename = "username";
$cookievalue = "Pepe";


setcookie($cookiename,$cookievalue)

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

    echo "Cookie: " . $cookiename . "establecida <br>";
    echo "Valor:  " . $cookievalue . htmlspecialchars($_COOKIE[$cookiename]);
    /*Modificamos el valor de la cookie*/
    $cookievalue = "José";
}

else {

echo "Cookie: ". $cookiename . " no está en el cliente <br>";

}

?>
</body>
</html>