
<!DOCTYPE html>
<html>

<head>
</head>

<body>

<?php

$resultado = 6;

$resultado = match($nota){

    0,1,2,3,4 => "Suspenso",
    5 => "Suficiente",
    6 => "Bien",
    7,8 => "Notable",
    9,10 => "Sobresaliente",
    default => "Sin nota",
};

echo $resultado;

    ?>
    </body>
</html>