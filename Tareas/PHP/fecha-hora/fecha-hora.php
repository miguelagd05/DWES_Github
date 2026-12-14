<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha-Hora</title>
</head>
<body>
    
    <?php
    
        echo  date_default_timezone_get();
        echo "<br>";
        date_default_timezone_set("Europe/Madrid");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s ");
        echo "<br>";
        date_default_timezone_set("Atlantic/Canary");
        echo "La fecha y hora actual es ".date("d-m-Y H:i:s ");
        echo "<br>";
        // Tiempo UNIX (desde el 1 de Enero de 1970 a las 0:00 GMT)
        //GMT: Greenwich Mean Time (Hora del Meridiano de Greemwich)
        // Devuelve el timestamp (en segundos)
        // mktime(hour,minute, second,month,day,year)
    $dia = mktime(0,0,0, 11,16,2026);
    echo "Hay ".date("l",$d)." días (unix) desde el 1 de Enero de 1970";
    echo "<br>";
    // time
    // Esta función devuelve la hora actual como una marca de tiempo Unix
    echo "Ahora son: ".time();
    echo "<br>";
    //Formato para el timestamp
    $t = time();
    $tiempoUnixActual = date("d,m-Y H:i:s", $t);
    echo $tiempoUnixActual;
    echo "<br>";
    ?>


</body>
</html>