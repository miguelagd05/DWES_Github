
<?php
/* Una "cookie" (galleta) es un pequeño fragmento de texto
que el servidor envia al navegador y este lo almacena.
El navegador envía la cookie, de nuevo, al servidor,
con cada solicitud HTTP.
Por este motivo, se puede recuperar información posteriormente.
Las "cookies" son ideales para almacenar la información
que se puede recuperar posteriormente:

- Nombre de usuario
- Estado de inicio de sesión
- Contenido del carrito de la compra
- Preferencias de idioma
- Seguimiento de la actividad del usuario
*/


/*1.Crear "cookie" */
/*
    Función setcookie(name,value,expire,path,domain,secure,httponly);

    Parámetros:
    - name (obligatorio): Nombre de la cookie
    - value (opcional): Valor de la cookie
    - expire (opcional): Caducidad de la cookie
    - path (opcional): Ruta del servidor de la cookie
    - domain (opcional): Dominio de la cookie
    - secure (opcional):  La cookie solamente se puede transmitir 
    a través de una conexión HTTPS (segura)
    -httponly (opcional): si está "true" indica que solamente se puede 
    acceder a ella a través de HTTP

Nota:
A la función "setcookie" hay que llamarla antes de que se envie 
cualquier resultado, ya que las cookies forman parte del encabezado HTTP 
*/

/*2. Recuperar "cookie"*/
/*
La variable superglobal $_COOKIE
nos permite recuperar el valor de una cookie
*/

$cookiename = "username";
$cookievalue = "Pepe";

/*1.Crear*/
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
}

else {

echo "Cookie: ". $cookiename . " no está en el cliente <br>";

}

?>
</body>
</html>