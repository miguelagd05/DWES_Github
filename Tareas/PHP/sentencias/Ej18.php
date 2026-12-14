<!DOCTYPE html>
<html>

<body>

<pre>

<?php

$finde = array("Viernes","Domingo");
$finde[0] = "Sabado";
var_dump($finde);
foreach ($finde as $dia){
    echo "$dia <br>";
}

    ?>

</pre>

</body>

</html>