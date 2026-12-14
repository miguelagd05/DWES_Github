<!DOCTYPE html>
<html>

<head>
</head>

<body>

<?php

// Inicializar la variable
$i = 1;
//Bucle
do {
    echo $i;
    $i++; 
     // if($i < 5) continue : MALA PRÁCTICA 
    // if($i == 5) break : MALA PRÁCTICA 
} while ($i < 11);

    ?>
</body>
</html>