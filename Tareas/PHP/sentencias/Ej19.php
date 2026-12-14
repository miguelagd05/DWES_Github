<!DOCTYPE html>
<html>

<body>

<pre>

<?php

$finde = array("6" => "Sábado", "7" => "Domingo");
var_dump($finde);
echo $finde["6"];
$finde["7"] = "DOMINGO";
var_dump($finde);
foreach($finde as $dias => $dia){
    echo "$dias: $dia <br>";  
}

    ?>

</pre>

</body>

</html>