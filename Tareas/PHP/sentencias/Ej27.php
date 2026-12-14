<!DOCTYPE html>
<html>

<body>

<pre>

<?php

$frutas = array("Plátano", "Manzana", "Pera");
array_push($frutas, "Naranja","Mandarina","Limón","Lima");
array_unshift($frutas, "Kiwi", "Fresas");
var_dump($frutas);
$comidaNoSaludable = array("Pizza","Hamburguesa","Chocolate");
$comida = array_merge($frutas, $comidaNoSaludable);
var_dump($comida);
array_splice($comida , 9, 11);
var_dump($comida);
array_pop($comida);
array_shift($comida);
var_dump($comida);
   ?>

</pre>

</body>

</html>